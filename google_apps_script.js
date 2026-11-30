/**
 * ═══════════════════════════════════════════════════════════════════
 *  Learning Curve — Google Apps Script
 *  Version: 3.0 (Fresh / Fixed)
 *  
 *  HOW TO DEPLOY:
 *  1. Open Google Sheet → Extensions → Apps Script
 *  2. Delete ALL existing code
 *  3. Paste this entire file
 *  4. Save (Ctrl+S)
 *  5. Deploy → New deployment → Web App
 *     - Execute as: Me
 *     - Who has access: Anyone
 *  6. Copy the new /exec URL and update in Laravel
 * ═══════════════════════════════════════════════════════════════════
 */

// ── Config ─────────────────────────────────────────────────────────
var SS_ID    = '1ciY9HXAqaJZYLmsn2Fw-TPfkt626mA-XXgH4fI-JPlM';
var TIMEZONE = 'Asia/Kolkata';

/**
 * IMPORTANT: Run this function ONCE from the editor to authorize Gmail + Sheets.
 * It will show the permission dialog automatically.
 */
function authorizeAll() {
  // This forces Gmail permission dialog to appear
  try {
    var threads = GmailApp.getInboxThreads(0, 1);
    Logger.log('Gmail OK — found ' + threads.length + ' thread(s)');
  } catch(e) {
    Logger.log('Gmail error: ' + e.message);
  }

  // This forces Sheets permission
  try {
    var ss = SpreadsheetApp.openById(SS_ID);
    Logger.log('Sheets OK — ' + ss.getName());
  } catch(e) {
    Logger.log('Sheets error: ' + e.message);
  }

  Logger.log('Authorization complete! Now deploy as Web App.');
}

// ── Entry Points ───────────────────────────────────────────────────
function doGet(e) {
  return handleRequest(e);
}

function doPost(e) {
  return handleRequest(e);
}

function handleRequest(e) {
  try {
    var params = {};

    // Safely get parameters
    if (e && e.parameter) {
      params = e.parameter;
    }

    // Also try POST body (JSON)
    if (e && e.postData && e.postData.contents) {
      try {
        var bodyData = JSON.parse(e.postData.contents);
        for (var key in bodyData) {
          params[key] = bodyData[key];
        }
      } catch (parseErr) {}
    }

    var job = params.job || 'sheet';

    // Route to correct handler
    if (job === 'mail')       return sendMail(params);
    if (job === 'read_inbox') return readInbox(params);
    if (job === 'reply_mail') return replyMail(params);
    if (job === 'mark_read')  return markRead(params);

    // Default: Sheet sync
    return syncSheet(params);

  } catch (err) {
    return respond({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════
//  SHEET SYNC — handles 3 actions:
//   action=sync          → upsert single row (real-time)
//   action=delete        → remove row by id
//   action=clear_and_load → bulk replace entire sheet
// ══════════════════════════════════════════════════════════════════
function syncSheet(params) {
  var ss         = SpreadsheetApp.openById(SS_ID);
  var sheetName  = params.sheet  || '';
  var action     = params.action || 'sync';

  if (!sheetName) {
    return respond({ success: false, error: 'No sheet name provided' });
  }

  if (action === 'clear_and_load') {
    return bulkLoad(ss, sheetName, params);
  }

  if (action === 'delete') {
    return deleteRow(ss, sheetName, params);
  }

  // Default: upsert single row (real-time insert/update)
  return upsertRow(ss, sheetName, params);
}

// ── Upsert: insert or update single row ────────────────────────────
function upsertRow(ss, sheetName, params) {
  var tab = getOrCreate(ss, sheetName);

  // Build data object — skip meta keys
  var metaKeys = { sheet: 1, action: 1, job: 1 };
  var keys = [];
  var vals = [];

  for (var k in params) {
    if (!metaKeys[k]) {
      keys.push(k);
      vals.push(formatVal(params[k]));
    }
  }

  if (keys.length === 0) {
    return respond({ success: false, error: 'No data to insert' });
  }

  var lastRow = tab.getLastRow();

  // If sheet is empty, write headers first
  if (lastRow === 0) {
    writeHeader(tab, keys);
    lastRow = 1;
  }

  // Get current headers
  var headers = tab.getRange(1, 1, 1, tab.getLastColumn()).getValues()[0];

  // Add any new columns that don't exist yet
  for (var i = 0; i < keys.length; i++) {
    if (headers.indexOf(keys[i]) === -1) {
      headers.push(keys[i]);
      tab.getRange(1, headers.length).setValue(keys[i])
         .setFontWeight('bold').setBackground('#1a7340').setFontColor('#ffffff');
    }
  }

  // Build row values aligned to headers
  var rowData = [];
  for (var h = 0; h < headers.length; h++) {
    var idx = keys.indexOf(headers[h]);
    rowData.push(idx >= 0 ? vals[idx] : '');
  }

  // Check if row with same id exists → update it
  var idIdx = keys.indexOf('id');
  if (idIdx >= 0 && lastRow > 1) {
    var idColIdx = headers.indexOf('id');
    if (idColIdx >= 0) {
      var idValues = tab.getRange(2, idColIdx + 1, lastRow - 1, 1).getValues();
      for (var r = 0; r < idValues.length; r++) {
        if (String(idValues[r][0]) === String(vals[idIdx])) {
          // Update existing row
          tab.getRange(r + 2, 1, 1, rowData.length).setValues([rowData]);
          return respond({ success: true, action: 'updated', row: r + 2, sheet: sheetName });
        }
      }
    }
  }

  // Insert new row
  tab.appendRow(rowData);
  styleLastRow(tab, headers.length);
  return respond({ success: true, action: 'inserted', sheet: sheetName });
}

// ── Delete row by id ───────────────────────────────────────────────
function deleteRow(ss, sheetName, params) {
  var tab = getOrCreate(ss, sheetName);
  var id  = String(params.id || '');

  if (!id) return respond({ success: false, error: 'No id to delete' });

  var lastRow = tab.getLastRow();
  if (lastRow < 2) return respond({ success: true, action: 'not_found' });

  var headers  = tab.getRange(1, 1, 1, tab.getLastColumn()).getValues()[0];
  var idColIdx = headers.indexOf('id');
  if (idColIdx < 0) return respond({ success: false, error: 'No id column' });

  var idValues = tab.getRange(2, idColIdx + 1, lastRow - 1, 1).getValues();
  for (var r = idValues.length - 1; r >= 0; r--) {
    if (String(idValues[r][0]) === id) {
      tab.deleteRow(r + 2);
      return respond({ success: true, action: 'deleted', id: id });
    }
  }

  return respond({ success: true, action: 'not_found', id: id });
}

// ── Bulk Load: clear entire sheet and reload all rows ──────────────
function bulkLoad(ss, sheetName, params) {
  var tab     = getOrCreate(ss, sheetName);
  var rawRows = [];

  try {
    rawRows = JSON.parse(params.rows || '[]');
  } catch (e) {
    return respond({ success: false, error: 'Invalid rows JSON: ' + e.message });
  }

  tab.clearContents();

  if (!rawRows || rawRows.length === 0) {
    return respond({ success: true, action: 'cleared', sheet: sheetName, rows: 0 });
  }

  var headers = Object.keys(rawRows[0]);

  // Write header row
  var headerRange = tab.getRange(1, 1, 1, headers.length);
  headerRange.setValues([headers]);
  headerRange.setFontWeight('bold').setBackground('#1a7340').setFontColor('#ffffff');

  // Write data rows with IST date conversion
  var dataRows = rowsToValues(rawRows, headers);
  if (dataRows.length > 0) {
    tab.getRange(2, 1, dataRows.length, headers.length).setValues(dataRows);
  }

  // Style alternating rows
  applyStripes(tab, dataRows.length, headers.length);
  tab.setFrozenRows(1);

  // Auto resize columns (max 10 cols for performance)
  var colsToResize = Math.min(headers.length, 10);
  try { tab.autoResizeColumns(1, colsToResize); } catch(e) {}

  return respond({ success: true, action: 'bulk_loaded', sheet: sheetName, rows: dataRows.length });
}

// ══════════════════════════════════════════════════════════════════
//  GMAIL — Send, Read Inbox, Reply, Mark Read
// ══════════════════════════════════════════════════════════════════
function sendMail(params) {
  // Guard against undefined params (e.g. when Run from editor without args)
  if (!params || typeof params !== 'object') {
    return respond({ success: false, error: 'No params provided. This function requires a web request.' });
  }

  var to       = params.to       || '';
  var subject  = params.subject  || '(No Subject)';
  var html     = params.html     || '';
  var fromName = params.from_name || 'Learning Curve';

  if (!to) {
    return respond({ success: false, error: 'Recipient email is required' });
  }

  try {
    GmailApp.sendEmail(to, subject, '', {
      htmlBody: html,
      name:     fromName,
    });
    return respond({ success: true, to: to, subject: subject });
  } catch (err) {
    return respond({ success: false, error: err.message });
  }
}

// Test function — run this from the editor to verify deployment works
function testScript() {
  Logger.log('=== Learning Curve Apps Script v3.0 ===');
  Logger.log('SS_ID: ' + SS_ID);

  try {
    var ss = SpreadsheetApp.openById(SS_ID);
    Logger.log('Sheet OK: ' + ss.getName());

    // Test: create a test sheet and write data
    var testSheet = getOrCreate(ss, 'Test - Connection');
    testSheet.clearContents();
    testSheet.getRange(1, 1, 1, 3).setValues([['Test', 'Time', 'Status']]);
    testSheet.getRange(2, 1, 1, 3).setValues([['Connection Test', toIST(new Date().toISOString()), 'SUCCESS']]);
    Logger.log('Test sheet written successfully!');

    // List all sheets
    var sheets = ss.getSheets().map(function(s){ return s.getName(); });
    Logger.log('All sheets: ' + sheets.join(', '));

  } catch(e) {
    Logger.log('ERROR: ' + e.message);
  }
}

// Run this to test if doPost/doGet work from web
function testWebRequest() {
  var mockE = { parameter: { sheet: 'Test - Web', action: 'sync', id: '1', name: 'Test User', email: 'test@test.com' } };
  var result = handleRequest(mockE);
  Logger.log('Web test result: ' + result.getContent());
}

function readInbox(params) {
  var query      = params.query || 'in:inbox';
  var maxResults = parseInt(params.max || '30', 10);

  try {
    var threads = GmailApp.search(query, 0, maxResults);
    var mails   = [];

    for (var i = 0; i < threads.length; i++) {
      var thread   = threads[i];
      var messages = thread.getMessages();
      var latest   = messages[messages.length - 1];

      mails.push({
        thread_id:     thread.getId(),
        subject:       thread.getFirstMessageSubject(),
        from:          latest.getFrom(),
        from_name:     latest.getFrom().replace(/<[^>]+>/, '').trim(),
        from_email:    extractEmail(latest.getFrom()),
        snippet:       latest.getPlainBody().substring(0, 200),
        body_html:     latest.getBody(),
        body_plain:    latest.getPlainBody(),
        date:          latest.getDate().toISOString(),
        is_unread:     thread.isUnread(),
        is_starred:    thread.isStarred(),
        message_count: messages.length
      });
    }

    return respond({ success: true, mails: mails, count: mails.length });
  } catch (err) {
    return respond({ success: false, error: err.message });
  }
}

function replyMail(params) {
  var threadId = params.thread_id || '';
  var body     = params.html || params.body || '';
  var fromName = params.from_name || 'Learning Curve';

  if (!threadId) return respond({ success: false, error: 'thread_id is required' });
  if (!body)     return respond({ success: false, error: 'Reply body is required' });

  try {
    var thread   = GmailApp.getThreadById(threadId);
    var messages = thread.getMessages();
    var last     = messages[messages.length - 1];

    last.reply('', { htmlBody: body, name: fromName });
    thread.markRead();

    return respond({ success: true, thread_id: threadId, action: 'replied' });
  } catch (err) {
    return respond({ success: false, error: err.message });
  }
}

function markRead(params) {
  var threadId = params.thread_id || '';
  if (!threadId) return respond({ success: false, error: 'thread_id is required' });

  try {
    GmailApp.getThreadById(threadId).markRead();
    return respond({ success: true, thread_id: threadId, action: 'marked_read' });
  } catch (err) {
    return respond({ success: false, error: err.message });
  }
}

// ══════════════════════════════════════════════════════════════════
//  HELPERS
// ══════════════════════════════════════════════════════════════════
function getOrCreate(ss, name) {
  var tab = ss.getSheetByName(name);
  if (!tab) {
    tab = ss.insertSheet(name);
  }
  return tab;
}

function writeHeader(tab, keys) {
  var range = tab.getRange(1, 1, 1, keys.length);
  range.setValues([keys]);
  range.setFontWeight('bold').setBackground('#1a7340').setFontColor('#ffffff');
  tab.setFrozenRows(1);
}

function styleLastRow(tab, colCount) {
  var row = tab.getLastRow();
  if (row < 2) return;
  var bg = row % 2 === 0 ? '#f0fdf4' : '#ffffff';
  tab.getRange(row, 1, 1, colCount).setBackground(bg);
}

function applyStripes(tab, dataCount, colCount) {
  for (var r = 2; r <= dataCount + 1; r++) {
    tab.getRange(r, 1, 1, colCount).setBackground(r % 2 === 0 ? '#f0fdf4' : '#ffffff');
  }
}

// Convert date strings to IST formatted strings
var DATE_KEYS = {
  created_at: 1, updated_at: 1, registered_at: 1, enrolled_at: 1,
  submitted_at: 1, approved_at: 1, completed_at: 1, paid_at: 1,
  sent_at: 1, last_at: 1, read_at: 1, date: 1
};

function formatVal(val) {
  if (val === null || val === undefined || val === '') return '';
  return String(val);
}

function toIST(val) {
  if (!val || val === '-' || val === 'null' || val === '') return val || '';
  try {
    var d = new Date(val);
    if (isNaN(d.getTime())) return String(val);
    return Utilities.formatDate(d, TIMEZONE, 'dd-MMM-yyyy HH:mm');
  } catch (e) {
    return String(val);
  }
}

function rowsToValues(rows, headers) {
  var result = [];
  for (var i = 0; i < rows.length; i++) {
    var row = rows[i];
    var rowVals = [];
    for (var h = 0; h < headers.length; h++) {
      var key = headers[h];
      var val = row[key];
      if (val === null || val === undefined) {
        rowVals.push('');
      } else if (DATE_KEYS[key]) {
        rowVals.push(toIST(String(val)));
      } else {
        rowVals.push(String(val));
      }
    }
    result.push(rowVals);
  }
  return result;
}

function extractEmail(fromStr) {
  var match = fromStr.match(/<([^>]+)>/);
  return match ? match[1] : fromStr.trim();
}

function respond(obj) {
  return ContentService
    .createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}
