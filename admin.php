<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduScan — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Clash+Display:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#07090f;--s1:#0d1117;--s2:#161b27;--s3:#1e2535;
  --accent:#3b82f6;--ag:rgba(59,130,246,.3);
  --green:#10b981;--gg:rgba(16,185,129,.25);
  --red:#ef4444;--yellow:#f59e0b;
  --text:#f0f4ff;--muted:#5a6a8a;
  --border:rgba(59,130,246,.12);--r:12px;
}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--bg);color:var(--text);font-family:'Clash Display',sans-serif;min-height:100vh;display:flex}

.sidebar{width:220px;background:var(--s1);border-right:1px solid var(--border);display:flex;flex-direction:column;padding:22px 0;position:sticky;top:0;height:100vh;flex-shrink:0}
.sb-logo{padding:0 20px 22px;border-bottom:1px solid var(--border);margin-bottom:16px}
.sb-logo .logo{font-size:1.2rem;font-weight:700;color:var(--accent)}
.sb-logo .logo b{color:var(--text)}
.sb-logo .sub{font-size:.6rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace;margin-top:2px}
.nav-grp{margin-bottom:6px}
.nav-glbl{font-size:.58rem;letter-spacing:3px;text-transform:uppercase;color:var(--muted);padding:0 20px 7px;font-family:'DM Mono',monospace}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 20px;cursor:pointer;transition:all .15s;border-left:3px solid transparent;font-size:.85rem;font-weight:600;color:var(--muted)}
.nav-item:hover{background:rgba(59,130,246,.04);color:var(--text)}
.nav-item.active{border-left-color:var(--accent);background:rgba(59,130,246,.07);color:var(--accent)}
.nav-icon{width:18px;text-align:center;font-size:.95rem}
.sb-foot{margin-top:auto;padding:18px 20px 0;border-top:1px solid var(--border)}
.sb-foot a{display:block;font-size:.75rem;font-family:'DM Mono',monospace;color:var(--muted);text-decoration:none;padding:6px 0;transition:color .2s}
.sb-foot a:hover{color:var(--accent)}

.content{flex:1;padding:32px 36px;overflow-x:hidden;min-width:0}
.page{display:none}.page.active{display:block}
.ph{margin-bottom:26px}
.ph-title{font-size:1.7rem;font-weight:700;letter-spacing:-.4px}
.ph-sub{font-size:.8rem;color:var(--muted);font-family:'DM Mono',monospace;margin-top:4px}

/* Stats */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:26px}
.sc{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);padding:18px}
.sc-lbl{font-size:.6rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace;margin-bottom:7px}
.sc-val{font-size:1.9rem;font-weight:700;line-height:1}
.sc-sub{font-size:.72rem;color:var(--muted);margin-top:3px;font-family:'DM Mono',monospace}
.ca{color:var(--accent)}.cg{color:var(--green)}.cr{color:var(--red)}.cy{color:var(--yellow)}

/* Panel */
.panel{background:var(--s1);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;margin-bottom:18px}
.ph2{padding:16px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.ph2-title{font-size:.9rem;font-weight:700}
.pb{padding:22px}

/* Buttons */
.btn{padding:7px 16px;border-radius:7px;border:none;cursor:pointer;font-family:'Clash Display',sans-serif;font-size:.8rem;font-weight:600;transition:all .2s}
.btn-sm{padding:5px 12px;font-size:.74rem}
.btn-a{background:var(--accent);color:#fff}
.btn-a:hover{box-shadow:0 0 16px var(--ag)}
.btn-g{background:var(--green);color:#fff}
.btn-g:hover{box-shadow:0 0 14px var(--gg)}
.btn-o{background:transparent;border:1px solid var(--border);color:var(--text)}
.btn-o:hover{border-color:var(--accent);color:var(--accent)}
.btn-d{background:transparent;border:1px solid rgba(239,68,68,.25);color:var(--red)}
.btn-d:hover{background:rgba(239,68,68,.08)}
.btn-y{background:var(--yellow);color:#000;font-weight:700}

/* Table */
.tbl-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.83rem}
th{text-align:left;padding:9px 13px;font-size:.6rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace;border-bottom:1px solid var(--border);white-space:nowrap}
td{padding:11px 13px;border-bottom:1px solid rgba(255,255,255,.025);vertical-align:middle}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(255,255,255,.012)}
.td-sid{font-family:'DM Mono',monospace;font-size:.78rem;color:var(--accent);font-weight:700}
.td-name{font-weight:600}
.badge{display:inline-block;padding:2px 9px;border-radius:100px;font-size:.7rem;font-weight:700}
.badge-csit{background:rgba(59,130,246,.1);color:var(--accent)}
.badge-bit{background:rgba(168,85,247,.1);color:#c084fc}
.badge-bsc{background:rgba(245,158,11,.1);color:var(--yellow)}
.badge-present{background:rgba(16,185,129,.1);color:var(--green)}
.badge-absent{background:rgba(239,68,68,.07);color:var(--red)}
.act-btns{display:flex;gap:7px}

/* Form */
.fg{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.fg3{grid-template-columns:1fr 1fr 1fr}
.ff{display:flex;flex-direction:column;gap:5px}
.ff-full{grid-column:1/-1}
.fl{font-size:.62rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace}
.fi,.fs,.fta{background:var(--s2);border:1px solid var(--border);border-radius:7px;color:var(--text);font-family:'Clash Display',sans-serif;font-size:.88rem;padding:10px 13px;transition:border-color .2s;outline:none;width:100%}
.fi:focus,.fs:focus,.fta:focus{border-color:var(--accent)}
.fs option{background:var(--s2)}
.fta{resize:vertical;min-height:70px}
.photo-drop{border:2px dashed var(--border);border-radius:9px;padding:22px;text-align:center;cursor:pointer;transition:border-color .2s;background:var(--s2)}
.photo-drop:hover{border-color:var(--accent)}
.photo-drop-icon{font-size:1.8rem;opacity:.4;margin-bottom:7px}
.photo-drop-txt{font-size:.75rem;color:var(--muted);font-family:'DM Mono',monospace}
.photo-preview{max-width:100%;max-height:110px;border-radius:7px;margin-top:10px;object-fit:cover}

/* QR result block after add */
.qr-result{display:none;background:var(--s2);border:1px solid var(--border);border-radius:var(--r);padding:22px;text-align:center;margin-top:18px}
.qr-result.show{display:block}
.qr-result-title{color:var(--green);font-size:.95rem;font-weight:700;margin-bottom:4px}
.qr-result-sub{font-size:.75rem;color:var(--muted);font-family:'DM Mono',monospace;margin-bottom:16px}

/* ID card preview */
.icp{background:linear-gradient(135deg,#0a1628,#0f1e3a);border:1px solid rgba(59,130,246,.2);border-radius:14px;padding:18px;width:280px;margin:0 auto;text-align:center}
.icp-top{font-size:.55rem;letter-spacing:3px;text-transform:uppercase;color:var(--muted)}
.icp-body{display:flex;gap:12px;text-align:left;margin-top:12px}
.icp-photo{width:68px;height:84px;border-radius:7px;background:var(--s3);border:1px solid var(--border);flex-shrink:0;overflow:hidden;display:flex;align-items:center;justify-content:center;font-size:1.7rem}
.icp-photo img{width:100%;height:100%;object-fit:cover}
.icp-f{margin-bottom:7px}
.icp-fl{font-size:.52rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace}
.icp-fv{font-size:.78rem;font-weight:600}
.icp-sid{font-size:.7rem;font-family:'DM Mono',monospace;color:var(--accent);font-weight:700;margin-top:10px;letter-spacing:2px}

/* Day card */
.day-hero{background:linear-gradient(135deg,#0f172a,#1e1b4b);border:1px solid rgba(124,58,237,.25);border-radius:var(--r);padding:24px;display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
.day-hero-info .lbl{font-size:.62rem;letter-spacing:2px;text-transform:uppercase;color:var(--muted);font-family:'DM Mono',monospace;margin-bottom:5px}
.day-hero-info .val{font-size:1.4rem;font-weight:700}
.day-hero-info .meta{font-size:.75rem;color:var(--muted);font-family:'DM Mono',monospace;margin-top:3px}

/* Progress */
.prog{height:4px;background:var(--s3);border-radius:2px;min-width:55px;overflow:hidden}
.prog-f{height:100%;background:var(--accent);border-radius:2px}

/* Attendance filter */
.att-filter{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.att-filter select{background:var(--s2);border:1px solid var(--border);border-radius:6px;color:var(--text);padding:7px 11px;font-family:'Clash Display',sans-serif;font-size:.82rem;outline:none}
.att-filter select:focus{border-color:var(--accent)}

/* modal */
.modal-ov{position:fixed;inset:0;background:rgba(0,0,0,.75);backdrop-filter:blur(4px);z-index:1000;display:none;align-items:center;justify-content:center}
.modal-ov.open{display:flex}
.modal{background:var(--s1);border:1px solid var(--border);border-radius:14px;padding:28px;width:90%;max-width:440px;box-shadow:0 20px 60px rgba(0,0,0,.5);animation:mIn .2s ease}
@keyframes mIn{from{opacity:0;transform:translateY(-14px) scale(.97)}to{opacity:1;transform:none}}
.modal-title{font-size:1.1rem;font-weight:700;margin-bottom:6px}
.modal-sub{font-size:.78rem;color:var(--muted);font-family:'DM Mono',monospace;margin-bottom:18px;line-height:1.6}
.modal-acts{display:flex;gap:10px;margin-top:18px}
.modal-acts .btn{flex:1;padding:11px}

/* toast */
#toast{position:fixed;bottom:28px;right:28px;z-index:2000;display:flex;flex-direction:column;gap:8px}
.ti{padding:11px 16px;border-radius:9px;font-size:.78rem;font-weight:600;font-family:'DM Mono',monospace;display:flex;align-items:center;gap:8px;animation:tIn .3s ease;max-width:290px;box-shadow:0 8px 24px rgba(0,0,0,.3)}
@keyframes tIn{from{opacity:0;transform:translateX(16px)}to{opacity:1;transform:none}}
.ti-s{background:#0a2016;border:1px solid var(--green);color:var(--green)}
.ti-e{background:#1f0a0a;border:1px solid var(--red);color:var(--red)}
.ti-i{background:#0a1020;border:1px solid var(--accent);color:var(--accent)}

@media(max-width:900px){
  body{flex-direction:column}
  .sidebar{width:100%;height:auto;position:static;flex-direction:row;overflow-x:auto;padding:10px 0}
  .sb-logo{display:none}.nav-glbl{display:none}
  .nav-item{flex-direction:column;gap:3px;padding:7px 14px;font-size:.7rem;white-space:nowrap}
  .content{padding:18px}
  .stats{grid-template-columns:1fr 1fr}
  .fg{grid-template-columns:1fr}.fg3{grid-template-columns:1fr}
}
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sb-logo">
    <div class="logo">Edu<b>Scan</b></div>
    <div class="sub">Admin Panel</div>
  </div>
  <div class="nav-grp">
    <div class="nav-glbl">Overview</div>
    <div class="nav-item active" onclick="goPage('dashboard')"><span class="nav-icon">⬡</span>Dashboard</div>
  </div>
  <div class="nav-grp">
    <div class="nav-glbl">Students</div>
    <div class="nav-item" onclick="goPage('add')"><span class="nav-icon">＋</span>Add Student</div>
    <div class="nav-item" onclick="goPage('records')"><span class="nav-icon">☰</span>Records</div>
  </div>
  <div class="nav-grp">
    <div class="nav-glbl">Attendance</div>
    <div class="nav-item" onclick="goPage('attendance')"><span class="nav-icon">◈</span>View Attendance</div>
    <div class="nav-item" onclick="goPage('days')"><span class="nav-icon">◷</span>Day Management</div>
  </div>
  <div class="sb-foot">
    <a href="index.html">→ Open Scanner</a>
    <a href="php/export_attendance.php?view=all" target="_blank">↓ Export All CSV</a>
  </div>
</aside>

<main class="content">

  <!-- Dashboard -->
  <div id="page-dashboard" class="page active">
    <div class="ph"><div class="ph-title">Dashboard</div><div class="ph-sub">Overview of today's attendance session</div></div>
    <div class="stats">
      <div class="sc"><div class="sc-lbl">Total Students</div><div class="sc-val ca" id="s-total">—</div><div class="sc-sub">Registered</div></div>
      <div class="sc"><div class="sc-lbl">Present Today</div><div class="sc-val cg" id="s-present">—</div><div class="sc-sub">Scanned faces</div></div>
      <div class="sc"><div class="sc-lbl">Absent Today</div><div class="sc-val cr" id="s-absent">—</div><div class="sc-sub">Not scanned</div></div>
      <div class="sc"><div class="sc-lbl">Active Day</div><div class="sc-val cy" id="s-day">—</div><div class="sc-sub" id="s-day-lbl">—</div></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
      <div class="panel">
        <div class="ph2"><span class="ph2-title">Quick Actions</span></div>
        <div class="pb" style="display:flex;flex-direction:column;gap:10px">
          <button class="btn btn-a" onclick="goPage('add')" style="padding:12px;font-size:.88rem">＋ Add New Student</button>
          <button class="btn btn-g" onclick="goPage('days')" style="padding:12px;font-size:.88rem">◷ Start New Day</button>
          <a href="index.html"><button class="btn btn-o" style="padding:12px;font-size:.88rem;width:100%">▶ Open Face Scanner</button></a>
          <button class="btn btn-o" onclick="goPage('attendance')" style="padding:12px;font-size:.88rem">◈ View Attendance Report</button>
        </div>
      </div>
      <div class="panel">
        <div class="ph2"><span class="ph2-title">Recent Scans</span><button class="btn btn-sm btn-o" onclick="loadDash()">↺</button></div>
        <div class="pb" id="recentScans"><div style="color:var(--muted);font-family:'DM Mono',monospace;font-size:.78rem">Loading…</div></div>
      </div>
    </div>
  </div>

  <!-- Add Student -->
  <div id="page-add" class="page">
    <div class="ph"><div class="ph-title">Add Student</div><div class="ph-sub">Register a student — their photo will be used for face recognition</div></div>
    <div class="panel">
      <div class="ph2"><span class="ph2-title">Student Information</span></div>
      <div class="pb">
        <form id="addForm" onsubmit="submitAdd(event)">
          <div class="fg">
            <div class="ff"><label class="fl">Full Name *</label><input class="fi" id="f_name" type="text" placeholder="e.g. Ram Bahadur Sharma" required></div>
            <div class="ff"><label class="fl">Age *</label><input class="fi" id="f_age" type="number" min="15" max="60" placeholder="e.g. 20" required></div>
            <div class="ff"><label class="fl">Gender *</label>
              <select class="fs" id="f_gender" required>
                <option value="">Select…</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="ff"><label class="fl">Course *</label>
              <select class="fs" id="f_course" required>
                <option value="">Select…</option>
                <option value="CSIT">CSIT</option>
                <option value="BIT">BIT</option>
                <option value="BSC">BSC</option>
              </select>
            </div>
            <div class="ff"><label class="fl">Semester *</label>
              <select class="fs" id="f_semester" required>
                <option value="">Select…</option>
                <option value="1">1st</option><option value="2">2nd</option><option value="3">3rd</option><option value="4">4th</option>
                <option value="5">5th</option><option value="6">6th</option><option value="7">7th</option><option value="8">8th</option>
              </select>
            </div>
            <div class="ff"><label class="fl">Email</label><input class="fi" id="f_email" type="email" placeholder="student@example.com"></div>
            <div class="ff"><label class="fl">Phone</label><input class="fi" id="f_phone" type="text" placeholder="98XXXXXXXX"></div>
            <div class="ff"><label class="fl">City</label><input class="fi" id="f_city" type="text" placeholder="e.g. Kathmandu"></div>
            <div class="ff"><label class="fl">Street</label><input class="fi" id="f_street" type="text" placeholder="Street address"></div>
            <div class="ff"><label class="fl">Country</label><input class="fi" id="f_country" type="text" value="Nepal"></div>
            <div class="ff ff-full">
              <label class="fl">Student Photo * (used for face recognition)</label>
              <div class="photo-drop" onclick="document.getElementById('photoIn').click()">
                <div class="photo-drop-icon">📷</div>
                <div class="photo-drop-txt">Click to upload clear face photo (JPG/PNG)<br>Make sure face is clearly visible and front-facing</div>
                <img class="photo-preview" id="photoPreview" style="display:none">
              </div>
              <input type="file" id="photoIn" accept="image/*" style="display:none" onchange="previewPhoto(this)">
            </div>
          </div>
          <div style="margin-top:22px;display:flex;gap:10px">
            <button type="submit" class="btn btn-a" style="padding:12px 28px;font-size:.9rem">Save Student</button>
            <button type="button" class="btn btn-o" onclick="clearAdd()" style="padding:12px 22px">Clear</button>
          </div>
        </form>
      </div>
    </div>
    <div class="qr-result" id="addResult">
      <div class="qr-result-title">✓ Student Registered Successfully!</div>
      <div class="qr-result-sub" id="addResultSub">Face data saved for recognition</div>
      <div class="icp" id="newIdCard">
        <div class="icp-top">EduScan Institute — Student ID</div>
        <div class="icp-body">
          <div class="icp-photo" id="newIdPhoto">👤</div>
          <div>
            <div class="icp-f"><div class="icp-fl">Name</div><div class="icp-fv" id="newIdName">—</div></div>
            <div class="icp-f"><div class="icp-fl">Age / Gender</div><div class="icp-fv" id="newIdAgeGender">—</div></div>
            <div class="icp-f"><div class="icp-fl">Course / Semester</div><div class="icp-fv" id="newIdCourse">—</div></div>
          </div>
        </div>
        <div class="icp-sid" id="newIdSid">—</div>
      </div>
      <div style="margin-top:14px;display:flex;gap:10px;justify-content:center">
        <button class="btn btn-o" onclick="window.print()">🖨 Print ID Card</button>
        <button class="btn btn-a" onclick="clearAdd()">＋ Add Another</button>
      </div>
    </div>
  </div>

  <!-- Student Records -->
  <div id="page-records" class="page">
    <div class="ph"><div class="ph-title">Student Records</div><div class="ph-sub">View, edit and manage all registered students</div></div>
    <div class="panel">
      <div class="ph2">
        <span class="ph2-title">All Students</span>
        <div style="display:flex;gap:9px;align-items:center">
          <input class="fi" type="text" id="searchQ" placeholder="Search name or ID…" oninput="filterStudents()" style="width:190px;padding:7px 11px;font-size:.8rem">
          <select class="fs" id="filterC" onchange="filterStudents()" style="padding:7px 11px;font-size:.8rem;width:120px">
            <option value="">All Courses</option>
            <option value="CSIT">CSIT</option><option value="BIT">BIT</option><option value="BSC">BSC</option>
          </select>
          <button class="btn btn-sm btn-o" onclick="loadStudents()">↺</button>
        </div>
      </div>
      <div class="tbl-wrap">
        <table><thead><tr><th>SID</th><th>Photo</th><th>Name</th><th>Course</th><th>Sem</th><th>Gender</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody id="studentTbody"><tr><td colspan="8" style="text-align:center;color:var(--muted);padding:32px;font-family:'DM Mono',monospace;font-size:.78rem">Loading…</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Attendance -->
  <div id="page-attendance" class="page">
    <div class="ph"><div class="ph-title">Attendance Records</div><div class="ph-sub">Filter and export attendance data</div></div>
    <div class="panel" style="margin-bottom:16px">
      <div class="pb" style="padding:14px 20px">
        <div class="att-filter">
          <select id="attCourse" onchange="loadAttendance()"><option value="">All Courses</option><option value="CSIT">CSIT</option><option value="BIT">BIT</option><option value="BSC">BSC</option></select>
          <select id="attSem" onchange="loadAttendance()">
            <option value="">All Semesters</option>
            <option value="1">Sem 1</option><option value="2">Sem 2</option><option value="3">Sem 3</option><option value="4">Sem 4</option>
            <option value="5">Sem 5</option><option value="6">Sem 6</option><option value="7">Sem 7</option><option value="8">Sem 8</option>
          </select>
          <select id="attView" onchange="loadAttendance()"><option value="today">Today Only</option><option value="all">All Records</option></select>
          <button class="btn btn-sm btn-o" onclick="loadAttendance()">↺ Refresh</button>
          <button class="btn btn-sm btn-o" onclick="exportCSV()">↓ CSV</button>
        </div>
      </div>
    </div>
    <div class="panel">
      <div class="ph2"><span class="ph2-title" id="attTitle">Attendance — Today</span><span id="attCountLbl" style="font-size:.72rem;font-family:'DM Mono',monospace;color:var(--muted)"></span></div>
      <div class="tbl-wrap">
        <table><thead><tr><th>SID</th><th>Name</th><th>Course</th><th>Sem</th><th>Gender</th><th>Status</th><th>Time</th><th>Attendance %</th></tr></thead>
        <tbody id="attTbody"><tr><td colspan="8" style="text-align:center;color:var(--muted);padding:32px;font-family:'DM Mono',monospace;font-size:.78rem">Loading…</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Day Management -->
  <div id="page-days" class="page">
    <div class="ph"><div class="ph-title">Day Management</div><div class="ph-sub">Start new attendance sessions</div></div>
    <div class="day-hero">
      <div class="day-hero-info">
        <div class="lbl">Current Active Day</div>
        <div class="val" id="curDay">Loading…</div>
        <div class="meta" id="curDayMeta">—</div>
      </div>
      <div style="display:flex;gap:10px">
        <button class="btn btn-y" onclick="openModal('newDayModal')" style="padding:12px 22px;font-size:.9rem">＋ Start New Day</button>
        <a href="index.html"><button class="btn btn-g" style="padding:12px 22px;font-size:.9rem">▶ Open Scanner</button></a>
      </div>
    </div>
    <div class="panel">
      <div class="ph2"><span class="ph2-title">Day History</span><button class="btn btn-sm btn-o" onclick="loadDayHist()">↺</button></div>
      <div class="tbl-wrap">
        <table><thead><tr><th>Day #</th><th>Date</th><th>Present</th><th>Absent</th><th>Total</th><th>Rate</th><th>Status</th></tr></thead>
        <tbody id="dayHistTbody"><tr><td colspan="7" style="text-align:center;color:var(--muted);padding:32px;font-family:'DM Mono',monospace;font-size:.78rem">Loading…</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

</main>

<!-- Edit modal -->
<div class="modal-ov" id="editModal">
  <div class="modal">
    <div class="modal-title">Edit Student</div>
    <div class="modal-sub">Update student information</div>
    <input type="hidden" id="edit_sid">
    <div class="fg">
      <div class="ff"><label class="fl">Full Name</label><input class="fi" id="edit_name" type="text"></div>
      <div class="ff"><label class="fl">Age</label><input class="fi" id="edit_age" type="number"></div>
      <div class="ff"><label class="fl">Gender</label>
        <select class="fs" id="edit_gender"><option value="Male">Male</option><option value="Female">Female</option><option value="Other">Other</option></select>
      </div>
      <div class="ff"><label class="fl">Course</label>
        <select class="fs" id="edit_course"><option value="CSIT">CSIT</option><option value="BIT">BIT</option><option value="BSC">BSC</option></select>
      </div>
      <div class="ff"><label class="fl">Semester</label>
        <select class="fs" id="edit_semester">
          <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option>
          <option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option>
        </select>
      </div>
      <div class="ff"><label class="fl">Phone</label><input class="fi" id="edit_phone" type="text"></div>
    </div>
    <div class="modal-acts">
      <button class="btn btn-o" onclick="closeModal('editModal')">Cancel</button>
      <button class="btn btn-a" onclick="submitEdit()">Save</button>
    </div>
  </div>
</div>

<!-- Delete modal -->
<div class="modal-ov" id="delModal">
  <div class="modal">
    <div class="modal-title" style="color:var(--red)">Delete Student</div>
    <div class="modal-sub" id="delTxt">This will permanently remove the student and all attendance records.</div>
    <input type="hidden" id="del_sid">
    <div class="modal-acts">
      <button class="btn btn-o" onclick="closeModal('delModal')">Cancel</button>
      <button class="btn btn-d" onclick="doDelete()">Delete</button>
    </div>
  </div>
</div>

<!-- New day modal -->
<div class="modal-ov" id="newDayModal">
  <div class="modal">
    <div class="modal-title" style="color:var(--yellow)">Start New Day?</div>
    <div class="modal-sub">This creates a new attendance session for today. All students start as Absent until they are recognized by the face scanner.</div>
    <div class="modal-acts">
      <button class="btn btn-o" onclick="closeModal('newDayModal')">Cancel</button>
      <button class="btn btn-y" onclick="doNewDay()">Yes, Start</button>
    </div>
  </div>
</div>

<div id="toast"></div>

<script>
function goPage(n) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
  document.getElementById('page-'+n).classList.add('active');
  document.querySelectorAll('.nav-item').forEach(i => {
    if (i.getAttribute('onclick')?.includes(`'${n}'`)) i.classList.add('active');
  });
  if (n==='dashboard') loadDash();
  if (n==='records') loadStudents();
  if (n==='attendance') loadAttendance();
  if (n==='days') { loadDayInfo(); loadDayHist(); }
}

// ── Dashboard ──
async function loadDash() {
  try {
    const d = await fetch('php/get_stats.php').then(r=>r.json());
    if (d.success) {
      document.getElementById('s-total').textContent   = d.total||0;
      document.getElementById('s-present').textContent = d.present||0;
      document.getElementById('s-absent').textContent  = d.absent||0;
      document.getElementById('s-day').textContent     = 'Day '+(d.day_number||'—');
      document.getElementById('s-day-lbl').textContent = d.day_date||'—';
      const r = document.getElementById('recentScans');
      r.innerHTML = d.recent?.length ? d.recent.map(x=>`
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
          <div style="width:30px;height:30px;border-radius:6px;background:var(--s3);display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700;color:var(--accent);overflow:hidden;flex-shrink:0">
            ${x.photo?`<img src="uploads/faces/${x.photo}" style="width:100%;height:100%;object-fit:cover">`:x.name.charAt(0)}
          </div>
          <div style="flex:1"><div style="font-size:.83rem;font-weight:600">${x.name}</div><div style="font-size:.68rem;font-family:'DM Mono',monospace;color:var(--muted)">${x.sid} · ${x.time}</div></div>
          <span class="badge badge-present" style="font-size:.66rem">Present</span>
        </div>`).join('') : '<div style="color:var(--muted);font-family:\'DM Mono\',monospace;font-size:.78rem;text-align:center;padding:16px 0">No scans today yet</div>';
    }
  } catch {}
}

// ── Photo preview ──
function previewPhoto(input) {
  const p = document.getElementById('photoPreview');
  if (input.files?.[0]) {
    const reader = new FileReader();
    reader.onload = e => { p.src = e.target.result; p.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}

// ── Add student ──
async function submitAdd(e) {
  e.preventDefault();
  const fd = new FormData();
  ['name','age','gender','course','semester','email','phone','city','street','country']
    .forEach(f => fd.append(f, document.getElementById('f_'+f).value));
  const ph = document.getElementById('photoIn').files[0];
  if (ph) fd.append('photo', ph);

  try {
    const d = await fetch('php/add_student.php',{method:'POST',body:fd}).then(r=>r.json());
    if (d.success) {
      showToast('s', `✓ Student added — SID: ${d.sid}`);
      showAddResult(d);
    } else {
      showToast('e', d.message||'Failed to add student');
    }
  } catch {
    showToast('e', 'Connection error — is PHP running?');
  }
}

function showAddResult(d) {
  document.getElementById('newIdName').textContent     = d.name;
  document.getElementById('newIdAgeGender').textContent = `${d.age} yrs / ${d.gender}`;
  document.getElementById('newIdCourse').textContent   = `${d.course} — Semester ${d.semester}`;
  document.getElementById('newIdSid').textContent      = d.sid;
  if (d.photo) document.getElementById('newIdPhoto').innerHTML = `<img src="uploads/faces/${d.photo}">`;
  document.getElementById('addResultSub').textContent = `SID: ${d.sid} — face photo registered for recognition`;
  const r = document.getElementById('addResult');
  r.classList.add('show'); r.scrollIntoView({behavior:'smooth',block:'center'});
}

function clearAdd() {
  document.getElementById('addForm').reset();
  document.getElementById('photoPreview').style.display = 'none';
  document.getElementById('addResult').classList.remove('show');
  document.getElementById('newIdPhoto').innerHTML = '👤';
}

// ── Students table ──
let allStudents = [];
async function loadStudents() {
  try {
    const d = await fetch('php/get_students.php').then(r=>r.json());
    if (d.success) { allStudents = d.students||[]; renderStudents(allStudents); }
  } catch { renderStudents([]); }
}
function renderStudents(list) {
  const tb = document.getElementById('studentTbody');
  if (!list.length) { tb.innerHTML = `<tr><td colspan="8" style="text-align:center;color:var(--muted);padding:32px;font-family:'DM Mono',monospace;font-size:.78rem">No students found</td></tr>`; return; }
  tb.innerHTML = list.map(s=>`
    <tr>
      <td class="td-sid">${s.sid}</td>
      <td><div style="width:34px;height:42px;border-radius:5px;overflow:hidden;background:var(--s3);display:flex;align-items:center;justify-content:center;font-size:.9rem">
        ${s.photo?`<img src="uploads/faces/${s.photo}" style="width:100%;height:100%;object-fit:cover" onerror="this.parentElement.textContent='👤'">`: '👤'}</div></td>
      <td class="td-name">${s.name}</td>
      <td><span class="badge badge-${s.course.toLowerCase()}">${s.course}</span></td>
      <td>Sem ${s.semester}</td>
      <td>${s.gender}</td>
      <td style="font-family:'DM Mono',monospace;font-size:.76rem;color:var(--muted)">${s.phone||'—'}</td>
      <td><div class="act-btns">
        <button class="btn btn-sm btn-o" onclick="openEdit('${s.sid}','${s.name}','${s.age||''}','${s.gender}','${s.course}','${s.semester}','${s.phone||''}')">Edit</button>
        <button class="btn btn-sm btn-d" onclick="openDel('${s.sid}','${s.name}')">Delete</button>
      </div></td>
    </tr>`).join('');
}
function filterStudents() {
  const q = document.getElementById('searchQ').value.toLowerCase();
  const c = document.getElementById('filterC').value;
  renderStudents(allStudents.filter(s=>
    (!q || s.name.toLowerCase().includes(q) || s.sid.toLowerCase().includes(q)) &&
    (!c || s.course===c)
  ));
}

// ── Edit ──
function openEdit(sid,name,age,gender,course,semester,phone) {
  ['sid','name','age','gender','course','semester','phone']
    .forEach(f=>document.getElementById('edit_'+f).value=arguments[['sid','name','age','gender','course','semester','phone'].indexOf(f)]);
  openModal('editModal');
}
async function submitEdit() {
  const fd = new FormData();
  ['sid','name','age','gender','course','semester','phone'].forEach(f=>fd.append(f,document.getElementById('edit_'+f).value));
  try {
    const d = await fetch('php/update_student.php',{method:'POST',body:fd}).then(r=>r.json());
    if (d.success) { showToast('s','✓ Student updated'); closeModal('editModal'); loadStudents(); }
    else showToast('e', d.message||'Update failed');
  } catch { showToast('e','Connection error'); }
}

// ── Delete ──
function openDel(sid,name) {
  document.getElementById('del_sid').value = sid;
  document.getElementById('delTxt').textContent = `Delete "${name}" (${sid})? All attendance records will also be removed.`;
  openModal('delModal');
}
async function doDelete() {
  const fd = new FormData(); fd.append('sid', document.getElementById('del_sid').value);
  try {
    const d = await fetch('php/delete_student.php',{method:'POST',body:fd}).then(r=>r.json());
    if (d.success) { showToast('s','✓ Student deleted'); closeModal('delModal'); loadStudents(); }
    else showToast('e', d.message||'Delete failed');
  } catch { showToast('e','Connection error'); }
}

// ── Attendance ──
async function loadAttendance() {
  const course = document.getElementById('attCourse').value;
  const sem    = document.getElementById('attSem').value;
  const view   = document.getElementById('attView').value;
  document.getElementById('attTitle').textContent = view==='today' ? 'Attendance — Today' : 'All Records';
  try {
    const d = await fetch(`php/get_attendance.php?course=${course}&semester=${sem}&view=${view}`).then(r=>r.json());
    if (d.success) renderAtt(d.records||[]);
  } catch { document.getElementById('attTbody').innerHTML = `<tr><td colspan="8" style="text-align:center;color:var(--muted);padding:30px;font-family:'DM Mono',monospace;font-size:.78rem">PHP not connected</td></tr>`; }
}
function renderAtt(list) {
  document.getElementById('attCountLbl').textContent = list.length + ' students';
  list.sort((a,b)=>{ if(a.course!==b.course)return a.course.localeCompare(b.course); if(a.semester!==b.semester)return a.semester-b.semester; return(b.pct||0)-(a.pct||0); });
  const tb = document.getElementById('attTbody');
  if (!list.length) { tb.innerHTML = `<tr><td colspan="8" style="text-align:center;color:var(--muted);padding:30px;font-family:'DM Mono',monospace;font-size:.78rem">No records</td></tr>`; return; }
  tb.innerHTML = list.map(r=>{
    const present = r.status==='Present'||r.today_status==='Present';
    const pct     = parseFloat(r.pct)||0;
    return `<tr>
      <td class="td-sid">${r.sid}</td>
      <td class="td-name">${r.name}</td>
      <td><span class="badge badge-${(r.course||'').toLowerCase()}">${r.course}</span></td>
      <td>Sem ${r.semester}</td>
      <td>${r.gender}</td>
      <td><span class="badge ${present?'badge-present':'badge-absent'}">${present?'Present':'Absent'}</span></td>
      <td style="font-family:'DM Mono',monospace;font-size:.76rem;color:${present?'var(--green)':'var(--muted)'}">${r.time||'—'}</td>
      <td><div style="display:flex;align-items:center;gap:7px"><div class="prog"><div class="prog-f" style="width:${pct}%"></div></div><span style="font-family:'DM Mono',monospace;font-size:.7rem;color:var(--muted)">${pct}%</span></div></td>
    </tr>`;}).join('');
}
function exportCSV() {
  const c=document.getElementById('attCourse').value, s=document.getElementById('attSem').value, v=document.getElementById('attView').value;
  window.open(`php/export_attendance.php?course=${c}&semester=${s}&view=${v}`);
}

// ── Days ──
async function loadDayInfo() {
  try {
    const d = await fetch('php/get_active_day.php').then(r=>r.json());
    document.getElementById('curDay').textContent    = d.success ? d.label : 'No active session';
    document.getElementById('curDayMeta').textContent = d.success ? d.date : 'Start a new day to begin scanning';
  } catch { document.getElementById('curDay').textContent = 'PHP not connected'; }
}
async function loadDayHist() {
  try {
    const d = await fetch('php/get_day_history.php').then(r=>r.json());
    const rows = d.days||[];
    const tb = document.getElementById('dayHistTbody');
    tb.innerHTML = rows.length ? rows.map(r=>{
      const rate = r.total ? Math.round((r.present/r.total)*100) : 0;
      return `<tr>
        <td style="font-weight:700;color:var(--accent)">Day ${r.day_number}</td>
        <td style="font-family:'DM Mono',monospace;font-size:.78rem">${r.date}</td>
        <td style="color:var(--green);font-weight:600">${r.present}</td>
        <td style="color:var(--red)">${r.absent}</td>
        <td>${r.total}</td>
        <td><div style="display:flex;align-items:center;gap:7px"><div class="prog"><div class="prog-f" style="width:${rate}%"></div></div><span style="font-family:'DM Mono',monospace;font-size:.7rem;color:var(--muted)">${rate}%</span></div></td>
        <td>${r.active==='1'?'<span class="badge badge-present">Active</span>':'<span style="color:var(--muted);font-size:.76rem;font-family:\'DM Mono\',monospace">—</span>'}</td>
      </tr>`;}).join('') : `<tr><td colspan="7" style="text-align:center;color:var(--muted);padding:30px;font-family:'DM Mono',monospace;font-size:.78rem">No days started</td></tr>`;
  } catch {}
}
async function doNewDay() {
  try {
    const d = await fetch('php/start_new_day.php',{method:'POST'}).then(r=>r.json());
    if (d.success) { showToast('s',`✓ Day ${d.day_number} started`); closeModal('newDayModal'); loadDayInfo(); loadDayHist(); }
    else showToast('e', d.message||'Failed');
  } catch { showToast('e','Connection error'); }
}

// ── Modal ──
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// ── Toast ──
function showToast(type,msg) {
  const t=document.getElementById('toast'), d=document.createElement('div');
  d.className=`ti ti-${type}`; d.innerHTML=`<span>${{s:'✓',e:'✕',i:'ℹ'}[type]||'•'}</span>${msg}`;
  t.appendChild(d); setTimeout(()=>d.remove(),4000);
}

loadDash();
</script>
</body>
</html>
