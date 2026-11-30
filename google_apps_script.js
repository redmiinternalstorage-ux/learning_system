/**
 * Learning Curve — Google Apps Script v4.0
 * 
 * SETUP STEPS:
 * 1. Paste this in Apps Script editor (delete old code first)
 * 2. Run "authorizeAll" function → allow ALL permissions
 * 3. Deploy → New deployment → Web App
 *    - Execute as: Me
 *    - Who has access: Anyone
 * 4. Copy the new /exec URL
 */

var SS_ID    = '1ciY9HXAqaJZYLmsn2Fw-TPfkt626mA-XXgH4fI-JPlM';
var TIMEZONE = 'Asia/Kolkata';

// ══ STEP 1: Run this first to get all permissions ══════════════
function authorizeAll() {
  Logger.log('=== Authorizing All Permissions ===');
  
  // Gmail permission
  try {
    var inbox = GmailApp.getInboxThreads(0, 1);
    Logger.log('✅ Gmail OK - inbox threads: ' + inbox.length);
  } catch(e) {
    Logger.log('❌ Gmail failed: ' + e.message);
  }
  
  // Sheets permission  
  try {
    var ss = SpreadsheetApp.openById(SS_ID);
    Logger.log('✅ Sheets OK - ' + ss.getName());
  } catch(e) {
    Logger.log('❌ Sheets failed: ' + e.message);
  }
  
  Logger.log('=== Done! Now REDEPLOY as new version ===');
}

// ══ ENTRY POINTS ══════════════════════════════════════════════
function doGet(e) {
  return handleRequest(e);
}

function doPost(e) {
  return handleRequest(e);
}

function handleRequest(e) {
  try {
    var p = getParams(e);
    var job = p.job || 'sheet';
    
    if (job === 'mail')        return jsonOut(sendMail(p));
    if (job === 'read_inbox')  return jsonOut(readInbox(p));
    if (job === 'reply_mail')  return jsonOut(replyMail(p));
    if (job === 'mark_read')   return jsonOut(markRead(p));
    
    return jsonOut(syncSheet(p));
  } catch(err) {
    return jsonOut({ success: false, error: err.message });
  }
}

function getParams(e) {
  var p = {};
  if (e && e.parameter) {
    for (var k in e.parameter) p[k] = e.parameter[k];
  }
  if (e && e.postData && e.postData.contents) {
    try {
      var b = JSON.parse(e.postData.contents);
      for (var k in b) p[k] = b[k];
    } catch(x) {}
  }
  return p;
}

// ══ SHEET SYNC ════════════════════════════════════════════════
function syncSheet(p) {
  var ss = SpreadsheetApp.openById(SS_ID);
  var sheetName = p.sheet || '';
  var action = p.action || 'sync';
  
  if (!sheetName) return { success: false, error: 'No sheet name' };
  if (action === 'clear_and_load') return bulkLoad(ss, sheetName, p);
  if (action === 'delete')         return deleteRow(ss, sheetName, p);
  return upsertRow(ss, sheetName, p);
}

function upsertRow(ss, name, p) {
  var tab  = getTab(ss, name);
  var skip = { sheet:1, action:1, job:1 };
  var keys = [], vals = [];
  
  for (var k in p) {
    if (!skip[k]) { keys.push(k); vals.push(fmtVal(p[k])); }
  }
  if (!keys.length) return { success: false, error: 'No data' };
  
  var lastRow = tab.getLastRow();
  if (lastRow === 0) {
    writeHeader(tab, keys);
    lastRow = 1;
  }
  
  var headers = tab.getRange(1, 1, 1, tab.getLastColumn()).getValues()[0];
  
  // Add missing columns
  for (var i = 0; i < keys.length; i++) {
    if (headers.indexOf(keys[i]) < 0) {
      headers.push(keys[i]);
      tab.getRange(1, headers.length).setValue(keys[i])
         .setFontWeight('bold').setBackground('#1a7340').setFontColor('#fff');
    }
  }
  
  var row = headers.map(function(h) {
    var idx = keys.indexOf(h);
    return idx >= 0 ? vals[idx] : '';
  });
  
  // Find existing by id
  var idIdx = keys.indexOf('id');
  if (idIdx >= 0 && lastRow > 1) {
    var idCol = headers.indexOf('id');
    if (idCol >= 0) {
      var ids = tab.getRange(2, idCol+1, lastRow-1, 1).getValues();
      for (var r = 0; r < ids.length; r++) {
        if (String(ids[r][0]) === String(vals[idIdx])) {
          tab.getRange(r+2, 1, 1, row.length).setValues([row]);
          return { success: true, action: 'updated', sheet: name };
        }
      }
    }
  }
  
  tab.appendRow(row);
  styleRow(tab, row.length);
  return { success: true, action: 'inserted', sheet: name };
}

function deleteRow(ss, name, p) {
  var tab = getTab(ss, name);
  var id  = String(p.id || '');
  if (!id) return { success: false, error: 'No id' };
  
  var last = tab.getLastRow();
  if (last < 2) return { success: true, action: 'not_found' };
  
  var hdrs   = tab.getRange(1,1,1,tab.getLastColumn()).getValues()[0];
  var idCol  = hdrs.indexOf('id');
  if (idCol < 0) return { success: false, error: 'No id column' };
  
  var ids = tab.getRange(2, idCol+1, last-1, 1).getValues();
  for (var r = ids.length-1; r >= 0; r--) {
    if (String(ids[r][0]) === id) {
      tab.deleteRow(r+2);
      return { success: true, action: 'deleted' };
    }
  }
  return { success: true, action: 'not_found' };
}

function bulkLoad(ss, name, p) {
  var tab  = getTab(ss, name);
  var rows = [];
  
  try { rows = JSON.parse(p.rows || '[]'); } 
  catch(e) { return { success: false, error: 'Bad JSON: ' + e.message }; }
  
  tab.clearContents();
  if (!rows || !rows.length) return { success: true, action: 'cleared', rows: 0 };
  
  var hdrs = Object.keys(rows[0]);
  tab.getRange(1, 1, 1, hdrs.length).setValues([hdrs])
     .setFontWeight('bold').setBackground('#1a7340').setFontColor('#fff');
  
  var DATE_COLS = {created_at:1,updated_at:1,registered_at:1,enrolled_at:1,
                   submitted_at:1,approved_at:1,completed_at:1,paid_at:1,date:1};
  
  var data = rows.map(function(r) {
    return hdrs.map(function(h) {
      var v = r[h];
      if (v === null || v === undefined) return '';
      if (DATE_COLS[h]) return toIST(String(v));
      return String(v);
    });
  });
  
  tab.getRange(2, 1, data.length, hdrs.length).setValues(data);
  
  // Alternating colors
  for (var i = 2; i <= data.length+1; i++) {
    tab.getRange(i, 1, 1, hdrs.length).setBackground(i%2===0 ? '#f0fdf4' : '#fff');
  }
  tab.setFrozenRows(1);
  try { tab.autoResizeColumns(1, Math.min(hdrs.length, 8)); } catch(e) {}
  
  return { success: true, action: 'bulk_loaded', sheet: name, rows: data.length };
}

// ══ GMAIL ════════════════════════════════════════════════════
function sendMail(p) {
  if (!p || !p.to) return { success: false, error: 'No recipient' };
  try {
    GmailApp.sendEmail(p.to, p.subject || '(No Subject)', '', {
      htmlBody:  p.html || '',
      name:      p.from_name || 'Learning Curve'
    });
    return { success: true, to: p.to };
  } catch(e) {
    return { success: false, error: e.message };
  }
}

function readInbox(p) {
  var query = p.query || 'in:inbox';
  var max   = parseInt(p.max || '30');
  
  try {
    var threads = GmailApp.search(query, 0, max);
    var mails   = threads.map(function(t) {
      var msgs  = t.getMessages();
      var last  = msgs[msgs.length - 1];
      var from  = last.getFrom();
      var isStarred = false;
      try { isStarred = t.isStarred(); } catch(e) {}
      var isUnread = false;
      try { isUnread = t.isUnread(); } catch(e) {}
      return {
        thread_id:     t.getId(),
        subject:       t.getFirstMessageSubject(),
        from:          from,
        from_name:     from.replace(/<[^>]+>/, '').trim(),
        from_email:    extractEmail(from),
        snippet:       last.getPlainBody().substring(0, 200),
        body_html:     last.getBody(),
        body_plain:    last.getPlainBody(),
        date:          last.getDate().toISOString(),
        is_unread:     isUnread,
        is_starred:    isStarred,
        message_count: msgs.length
      };
    });
    return { success: true, mails: mails, count: mails.length };
  } catch(e) {
    return { success: false, error: e.message };
  }
}

function replyMail(p) {
  if (!p.thread_id) return { success: false, error: 'No thread_id' };
  try {
    var t    = GmailApp.getThreadById(p.thread_id);
    var msgs = t.getMessages();
    msgs[msgs.length-1].reply('', {
      htmlBody: p.html || p.body || '',
      name:     p.from_name || 'Learning Curve'
    });
    t.markRead();
    return { success: true, action: 'replied' };
  } catch(e) {
    return { success: false, error: e.message };
  }
}

function markRead(p) {
  if (!p.thread_id) return { success: false, error: 'No thread_id' };
  try {
    GmailApp.getThreadById(p.thread_id).markRead();
    return { success: true, action: 'marked_read' };
  } catch(e) {
    return { success: false, error: e.message };
  }
}

// ══ HELPERS ═══════════════════════════════════════════════════
function getTab(ss, name) {
  return ss.getSheetByName(name) || ss.insertSheet(name);
}

function writeHeader(tab, keys) {
  tab.getRange(1,1,1,keys.length).setValues([keys])
     .setFontWeight('bold').setBackground('#1a7340').setFontColor('#fff');
  tab.setFrozenRows(1);
}

function styleRow(tab, cols) {
  var r = tab.getLastRow();
  if (r >= 2) tab.getRange(r,1,1,cols).setBackground(r%2===0?'#f0fdf4':'#fff');
}

function fmtVal(v) {
  if (v === null || v === undefined) return '';
  return String(v);
}

function toIST(v) {
  if (!v || v==='-') return v||'';
  try {
    var d = new Date(v);
    if (isNaN(d.getTime())) return String(v);
    return Utilities.formatDate(d, TIMEZONE, 'dd-MMM-yyyy HH:mm');
  } catch(e) { return String(v); }
}

function extractEmail(s) {
  var m = s.match(/<([^>]+)>/);
  return m ? m[1] : s.trim();
}

function jsonOut(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj))
                       .setMimeType(ContentService.MimeType.JSON);
}

// ══ TEST FUNCTIONS ════════════════════════════════════════════
function testScript() {
  Logger.log('=== Test v4.0 ===');
  try {
    var ss = SpreadsheetApp.openById(SS_ID);
    Logger.log('Sheets: ' + ss.getName());
    
    var t = getTab(ss, 'Test-Connection');
    t.clearContents();
    t.getRange(1,1).setValue('Connected at: ' + toIST(new Date().toISOString()));
    Logger.log('Write test OK');
  } catch(e) { Logger.log('Sheets error: ' + e.message); }
  
  try {
    var threads = GmailApp.getInboxThreads(0, 1);
    Logger.log('Gmail OK: ' + threads.length + ' thread(s)');
  } catch(e) { Logger.log('Gmail error: ' + e.message); }
}

function testWebRequest() {
  var mockE = {
    parameter: { sheet:'Test-Web', action:'sync', id:'99', name:'Web Test', email:'test@test.com' }
  };
  Logger.log(handleRequest(mockE).getContent());
}
