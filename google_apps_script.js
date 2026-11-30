/**
 * ═══════════════════════════════════════════════════════════════════════
 *  Learning Curve — Google Apps Script Webhook
 *  Handles: Sheet sync (data storage) + Gmail mail send + Inbox read
 *  Deploy as Web App: Execute as "Me", Access: "Anyone"
 * ═══════════════════════════════════════════════════════════════════════
 */

const SPREADSHEET_ID = '1ciY9HXAqaJZYLmsn2Fw-TPfkt626mA-XXgH4fI-JPlM';
const TIMEZONE = 'Asia/Kolkata'; // IST — UTC+5:30

// Format date to IST string
function toIST(dateVal) {
  if (!dateVal) return '-';
  try {
    const d = new Date(dateVal);
    if (isNaN(d.getTime())) return String(dateVal);
    return Utilities.formatDate(d, TIMEZONE, 'dd-MMM-yyyy HH:mm:ss');
  } catch(e) {
    return String(dateVal);
  }
}

// ── Main Entry Point ───────────────────────────────────────────────────
function doGet(e) {
  try {
    const params = (e && e.parameter) ? e.parameter : {};
    const job    = params.job || 'sheet';

    if (job === 'mail')         return handleSendMail(params);
    if (job === 'read_inbox')   return handleReadInbox(params);
    if (job === 'reply_mail')   return handleReplyMail(params);
    if (job === 'mark_read')    return handleMarkRead(params);

    // Default: sheet sync
    return handleSheet(params);

  } catch (err) {
    return jsonResponse({ success: false, error: err.message, stack: err.stack });
  }
}

function doPost(e) {
  try {
    // Support both GET params and POST body
    let params = {};
    if (e && e.parameter) {
      params = e.parameter;
    }
    if (e && e.postData && e.postData.contents) {
      try {
        const body = JSON.parse(e.postData.contents);
        params = Object.assign({}, params, body);
      } catch(pe) {}
    }

    const job = params.job || 'sheet';

    if (job === 'mail')         return handleSendMail(params);
    if (job === 'read_inbox')   return handleReadInbox(params);
    if (job === 'reply_mail')   return handleReplyMail(params);
    if (job === 'mark_read')    return handleMarkRead(params);

    return handleSheet(params);
  } catch (err) {
    return jsonResponse({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════════
//  SHEET SYNC HANDLERS
// ══════════════════════════════════════════════════════════════════════
function handleSheet(params) {
  const ss     = SpreadsheetApp.openById(SPREADSHEET_ID);
  const action = params.action || 'sync';
  const sheet  = params.sheet;

  if (!sheet) return jsonResponse({ success: false, error: 'No sheet specified' });

  if (action === 'clear_and_load') {
    return handleBulkLoad(ss, sheet, params);
  }
  if (action === 'delete') {
    return handleDeleteRow(ss, sheet, params);
  }
  // Default: upsert single row
  return handleUpsert(ss, sheet, params);
}

// ── Bulk load (clear sheet, reload all rows) ───────────────────────────
function handleBulkLoad(ss, sheetName, params) {
  const tab    = getOrCreateSheet(ss, sheetName);
  const rawRows = params.rows ? JSON.parse(params.rows) : [];

  if (rawRows.length === 0) {
    tab.clearContents();
    return jsonResponse({ success: true, action: 'cleared', sheet: sheetName, rows: 0 });
  }

  const headers = Object.keys(rawRows[0]);

  // Convert date/time columns to IST
  const dateKeys = ['created_at','updated_at','registered_at','enrolled_at','submitted_at',
                    'approved_at','completed_at','paid_at','sent_at','last_at','date'];
  const data = rawRows.map(r => headers.map(h => {
    const v = r[h];
    if (dateKeys.includes(h) && v && v !== '-') return toIST(v);
    return v ?? '';
  }));

  tab.clearContents();
  tab.getRange(1, 1, 1, headers.length).setValues([headers])
     .setFontWeight('bold')
     .setBackground('#1a7340')
     .setFontColor('#ffffff');

  if (data.length > 0) {
    tab.getRange(2, 1, data.length, headers.length).setValues(data);
  }

  styleSheet(tab, headers.length);
  return jsonResponse({ success: true, action: 'bulk_loaded', sheet: sheetName, rows: data.length });
}

// ── Upsert single row ──────────────────────────────────────────────────
function handleUpsert(ss, sheetName, params) {
  const tab = getOrCreateSheet(ss, sheetName);
  const id  = params.id;

  // Build row data (exclude meta params)
  const skip = ['sheet', 'action', 'job'];
  const keys = Object.keys(params).filter(k => !skip.includes(k));

  if (tab.getLastRow() === 0) {
    // Write header
    tab.getRange(1, 1, 1, keys.length).setValues([keys])
       .setFontWeight('bold').setBackground('#1a7340').setFontColor('#ffffff');
  }

  const headers = tab.getRange(1, 1, 1, tab.getLastColumn()).getValues()[0];
  const values  = headers.map(h => params[h] ?? '');

  if (id) {
    const idCol   = headers.indexOf('id') + 1;
    const lastRow = tab.getLastRow();
    if (idCol > 0 && lastRow > 1) {
      const idData = tab.getRange(2, idCol, lastRow - 1, 1).getValues();
      for (let i = 0; i < idData.length; i++) {
        if (String(idData[i][0]) === String(id)) {
          tab.getRange(i + 2, 1, 1, values.length).setValues([values]);
          return jsonResponse({ success: true, action: 'updated', row: i + 2 });
        }
      }
    }
  }

  tab.appendRow(values);
  return jsonResponse({ success: true, action: 'inserted', sheet: sheetName });
}

// ── Delete row by ID ───────────────────────────────────────────────────
function handleDeleteRow(ss, sheetName, params) {
  const tab = getOrCreateSheet(ss, sheetName);
  const id  = String(params.id || '');
  if (!id) return jsonResponse({ success: false, error: 'No id provided' });

  const lastRow = tab.getLastRow();
  if (lastRow < 2) return jsonResponse({ success: true, action: 'not_found' });

  const headers = tab.getRange(1, 1, 1, tab.getLastColumn()).getValues()[0];
  const idCol   = headers.indexOf('id') + 1;
  if (idCol < 1) return jsonResponse({ success: false, error: 'No id column' });

  const idData = tab.getRange(2, idCol, lastRow - 1, 1).getValues();
  for (let i = idData.length - 1; i >= 0; i--) {
    if (String(idData[i][0]) === id) {
      tab.deleteRow(i + 2);
      return jsonResponse({ success: true, action: 'deleted', id });
    }
  }
  return jsonResponse({ success: true, action: 'not_found', id });
}

// ══════════════════════════════════════════════════════════════════════
//  MAIL SEND HANDLER
// ══════════════════════════════════════════════════════════════════════
function handleSendMail(params) {
  if (!params || typeof params !== 'object') {
    return jsonResponse({ success: false, error: 'No params received' });
  }
  const to       = params.to       || '';
  const subject  = params.subject  || '(No Subject)';
  const html     = params.html     || '';
  const fromName = params.from_name || 'Learning Curve';

  if (!to) return jsonResponse({ success: false, error: 'No recipient email provided' });

  try {
    GmailApp.sendEmail(to, subject, '', {
      htmlBody: html,
      name:     fromName,
    });
    return jsonResponse({ success: true, to, subject });
  } catch (err) {
    return jsonResponse({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════════
//  INBOX READ HANDLER  — returns received mails
// ══════════════════════════════════════════════════════════════════════
function handleReadInbox(params) {
  try {
    const maxResults = parseInt(params.max || '30');
    const query      = params.query || 'in:inbox';
    const threads    = GmailApp.search(query, 0, maxResults);
    const mails      = [];

    threads.forEach(function(thread) {
      const messages = thread.getMessages();
      const latest   = messages[messages.length - 1];

      mails.push({
        thread_id:    thread.getId(),
        subject:      thread.getFirstMessageSubject(),
        from:         latest.getFrom(),
        from_name:    latest.getFrom().replace(/<.*>/, '').trim(),
        from_email:   extractEmail(latest.getFrom()),
        snippet:      thread.getLastMessageDate() ? latest.getPlainBody().substring(0, 200) : '',
        body_html:    latest.getBody(),
        body_plain:   latest.getPlainBody(),
        date:         latest.getDate().toISOString(),
        is_unread:    thread.isUnread(),
        is_starred:   thread.isStarred(),
        message_count: messages.length,
        labels:       thread.getLabels().map(l => l.getName()),
      });
    });

    return jsonResponse({ success: true, mails, count: mails.length });
  } catch (err) {
    return jsonResponse({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════════
//  REPLY TO MAIL HANDLER
// ══════════════════════════════════════════════════════════════════════
function handleReplyMail(params) {
  try {
    const threadId = params.thread_id || '';
    const replyHtml = params.html || params.body || '';
    const fromName  = params.from_name || 'Learning Curve';

    if (!threadId) return jsonResponse({ success: false, error: 'No thread_id' });
    if (!replyHtml) return jsonResponse({ success: false, error: 'No reply body' });

    const thread   = GmailApp.getThreadById(threadId);
    if (!thread) return jsonResponse({ success: false, error: 'Thread not found' });

    const messages = thread.getMessages();
    const last     = messages[messages.length - 1];

    last.reply('', {
      htmlBody: replyHtml,
      name:     fromName,
    });

    // Mark thread as read after replying
    thread.markRead();

    return jsonResponse({ success: true, thread_id: threadId, action: 'replied' });
  } catch (err) {
    return jsonResponse({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════════
//  MARK READ HANDLER
// ══════════════════════════════════════════════════════════════════════
function handleMarkRead(params) {
  try {
    const threadId = params.thread_id || '';
    if (!threadId) return jsonResponse({ success: false, error: 'No thread_id' });

    const thread = GmailApp.getThreadById(threadId);
    if (!thread) return jsonResponse({ success: false, error: 'Thread not found' });

    thread.markRead();
    return jsonResponse({ success: true, thread_id: threadId, action: 'marked_read' });
  } catch (err) {
    return jsonResponse({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════════
//  HELPERS
// ══════════════════════════════════════════════════════════════════════
function getOrCreateSheet(ss, name) {
  let tab = ss.getSheetByName(name);
  if (!tab) {
    tab = ss.insertSheet(name);
  }
  return tab;
}

function styleSheet(tab, colCount) {
  if (tab.getLastRow() > 1) {
    const dataRange = tab.getRange(2, 1, tab.getLastRow() - 1, colCount);
    // Alternating row colors
    for (let r = 2; r <= tab.getLastRow(); r++) {
      tab.getRange(r, 1, 1, colCount)
         .setBackground(r % 2 === 0 ? '#f0fdf4' : '#ffffff');
    }
  }
  tab.setFrozenRows(1);
  try { tab.autoResizeColumns(1, colCount); } catch(e) {}
}

function extractEmail(fromStr) {
  const match = fromStr.match(/<(.+?)>/);
  return match ? match[1] : fromStr.trim();
}

function jsonResponse(obj) {
  return ContentService
    .createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}
