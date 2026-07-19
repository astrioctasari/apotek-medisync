<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medisync Admin - Regional Pharmacy Center</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box;}
:root{
  --green:#2E7D32;--green-light:#E8F5E9;
  --bg:#F5F7F8;--white:#fff;--border:#E5E7EB;
  --text:#111827;--text2:#6B7280;
  --shadow:0 2px 12px rgba(0,0,0,.05);
  --rc:16px;--ri:10px;--rb:10px;
}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);font-size:14px;overflow-x:hidden;}

/* SIDEBAR */
.sidebar{position:fixed;left:0;top:0;width:260px;height:100vh;background:#fff;border-right:1px solid var(--border);z-index:100;display:flex;flex-direction:column;overflow-y:auto;}
.s-logo{padding:22px 20px 16px;border-bottom:1px solid var(--border);}
.s-brand{font-size:15px;font-weight:700;color:var(--green);}
.s-sub{font-size:11px;color:var(--text2);margin-top:2px;}
.s-nav{padding:14px 12px;flex:1;}
.ni{display:flex;align-items:center;gap:10px;padding:11px 14px;border-radius:10px;cursor:pointer;color:var(--text2);font-size:13.5px;font-weight:500;margin-bottom:3px;transition:all .12s;white-space:nowrap;}
.ni:hover{background:#F3F4F6;}
.ni.active{background:var(--green-light);color:var(--green);}
.ni svg{width:17px;height:17px;flex-shrink:0;}

/* HEADER */
.header{position:fixed;left:260px;right:0;top:0;height:72px;background:#fff;border-bottom:1px solid var(--border);z-index:99;display:flex;align-items:center;padding:0 24px;gap:16px;}
.searchbar{display:flex;align-items:center;gap:8px;background:#F3F4F6;border-radius:var(--ri);padding:0 14px;width:360px;height:40px;flex-shrink:0;}
.searchbar input{border:none;background:transparent;outline:none;font-family:'Inter',sans-serif;font-size:13px;color:var(--text);width:100%;}
.searchbar input::placeholder{color:#9CA3AF;}
.h-right{margin-left:auto;display:flex;align-items:center;gap:14px;}
.nbtn{position:relative;width:38px;height:38px;border-radius:50%;background:#F3F4F6;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.nbadge{position:absolute;top:1px;right:1px;background:#DC2626;color:#fff;border-radius:50%;width:15px;height:15px;font-size:9px;display:flex;align-items:center;justify-content:center;font-weight:700;}
.uinfo{display:flex;align-items:center;gap:10px;}
.urole{font-size:10px;font-weight:700;color:var(--green);letter-spacing:.4px;text-align:right;}
.uname{font-size:13px;font-weight:600;text-align:right;}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--green);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;}

/* MAIN */
.main{margin-left:260px;padding-top:72px;min-height:100vh;}
.page{display:none;padding:26px 26px;}
.page.active{display:block;}
.ptitle{font-size:21px;font-weight:700;}
.psub{font-size:13px;color:var(--text2);margin-top:3px;}
.pheader{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px;}

/* CARDS */
.card{background:#fff;border-radius:var(--rc);box-shadow:var(--shadow);overflow:hidden;}
.card-p{background:#fff;border-radius:var(--rc);box-shadow:var(--shadow);padding:20px;}
.ch{padding:14px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;}
.ctitle{font-size:14px;font-weight:600;}

/* TABLE — key fix: table-layout fixed, word-wrap, no overflow hidden on td */
.tbl-wrap{overflow-x:auto;width:100%;}
table{width:100%;border-collapse:collapse;table-layout:fixed;}
th{font-size:11px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:.4px;padding:11px 14px;text-align:left;background:#F9FAFB;border-bottom:1px solid var(--border);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
td{padding:11px 14px;border-bottom:1px solid var(--border);font-size:13px;word-break:break-word;overflow-wrap:break-word;vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:#FAFAFA;}

/* BADGES */
.badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:600;white-space:nowrap;}
.b-red{background:#FEF2F2;color:#DC2626;}
.b-yellow{background:#FFFBEB;color:#D97706;}
.b-green{background:#F0FDF4;color:#16A34A;}
.b-gray{background:#F3F4F6;color:#6B7280;}
.b-blue{background:#EFF6FF;color:#2563EB;}

/* KPI */
.kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
.kpi{background:#fff;border-radius:var(--rc);padding:18px;box-shadow:var(--shadow);min-height:115px;display:flex;flex-direction:column;gap:6px;}
.kpi-label{font-size:10.5px;font-weight:700;color:var(--text2);letter-spacing:.5px;text-transform:uppercase;}
.kpi-val{font-size:24px;font-weight:700;line-height:1.1;}
.kpi-sub{font-size:11px;color:#DC2626;}

/* DASH LAYOUT */
.dash-grid{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,3fr);gap:18px;}

/* NOTIF */
.notif-list{padding:14px;}
.ni-item{padding:12px 0;border-bottom:1px solid var(--border);}
.ni-item:last-child{border-bottom:none;}
.ni-type{font-size:11.5px;font-weight:700;margin-bottom:3px;}
.ni-detail{font-size:12px;color:var(--text);line-height:1.5;}
.ni-time{font-size:11px;color:#9CA3AF;margin-top:3px;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:5px;padding:9px 16px;border-radius:var(--rb);font-family:'Inter',sans-serif;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:all .12s;white-space:nowrap;}
.btn-p{background:var(--green);color:#fff;}
.btn-p:hover{background:#1B5E20;}
.btn-o{background:#fff;color:var(--text);border:1px solid var(--border);}
.btn-o:hover{background:#F9FAFB;}
.btn-d{background:#DC2626;color:#fff;}
.btn-d:hover{background:#B91C1C;}
.btn-sm{padding:7px 13px;font-size:12px;}

/* VIEW ALL */
.view-all{width:100%;padding:13px;text-align:center;background:none;border:none;border-top:1px solid var(--border);color:var(--green);font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;font-size:13px;}
.view-all:hover{background:var(--green-light);}

/* PAGINATION */
.pagi{display:flex;align-items:center;gap:5px;padding:14px 18px;border-top:1px solid var(--border);flex-wrap:wrap;}
.pbtn{min-width:32px;height:32px;padding:0 8px;border-radius:8px;border:1px solid var(--border);background:#fff;cursor:pointer;font-size:12px;font-weight:500;display:inline-flex;align-items:center;justify-content:center;font-family:'Inter',sans-serif;}
.pbtn.active{background:var(--green);color:#fff;border-color:var(--green);}
.pbtn:hover:not(.active){background:#F3F4F6;}
.pbtn:disabled{opacity:.4;cursor:default;}

/* FILTER BAR */
.fbar{display:flex;align-items:center;gap:10px;margin-bottom:18px;flex-wrap:wrap;}
.fbar select,.fbar input[type=text],.fbar input[type=date]{padding:8px 12px;border:1px solid var(--border);border-radius:var(--ri);font-family:'Inter',sans-serif;font-size:13px;outline:none;background:#fff;}
.fbar select:focus,.fbar input:focus{border-color:var(--green);}

/* STAT CARDS */
.stat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:22px;}
.stat-card{background:#fff;border-radius:var(--rc);padding:18px;box-shadow:var(--shadow);}
.stat-label{font-size:12px;color:var(--text2);font-weight:500;}
.stat-val{font-size:22px;font-weight:700;margin:4px 0;}
.stat-up{font-size:12px;color:#16A34A;}
.stat-dn{font-size:12px;color:#DC2626;}
.stat-nu{font-size:12px;color:var(--text2);}

/* MODAL */
.moverlay{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;display:none;align-items:center;justify-content:center;}
.moverlay.show{display:flex;}
.modal{background:#fff;border-radius:var(--rc);padding:26px;width:460px;max-width:94vw;max-height:90vh;overflow-y:auto;}
.modal-sm{width:380px;}
.mtitle{font-size:17px;font-weight:700;margin-bottom:18px;}
.fg{margin-bottom:14px;}
.fg label{font-size:12px;font-weight:600;color:var(--text2);display:block;margin-bottom:5px;}
.fg input,.fg select,.fg textarea{width:100%;padding:9px 13px;border:1px solid var(--border);border-radius:var(--ri);font-family:'Inter',sans-serif;font-size:13px;outline:none;}
.fg input:focus,.fg select:focus,.fg textarea:focus{border-color:var(--green);}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.mactions{display:flex;gap:10px;justify-content:flex-end;margin-top:18px;}

/* DETAIL LAYOUTS */
.det-layout{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,3fr);gap:22px;}
.rx-layout{display:grid;grid-template-columns:minmax(0,55fr) minmax(0,45fr);gap:22px;}
.proc-layout{display:grid;grid-template-columns:minmax(0,65fr) minmax(0,35fr);gap:22px;}

/* BREADCRUMB */
.bc{font-size:12px;color:var(--text2);margin-bottom:14px;}
.bc span{cursor:pointer;color:var(--green);}
.bc span:hover{text-decoration:underline;}

/* SECTION BLOCKS */
.sec-title{font-size:11px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:.5px;margin:18px 0 10px;padding-top:14px;border-top:1px solid var(--border);}
.sec-title.first{border-top:none;padding-top:0;margin-top:0;}
.srow{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:13px;}
.srow:last-child{border-bottom:none;}
.comp-item{padding:10px 0;border-bottom:1px solid var(--border);}
.comp-item:last-child{border-bottom:none;}
.allergy{background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:14px;}
.allergy-title{font-size:11px;font-weight:700;color:#DC2626;text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px;}

/* PDF viewer */
.pdf-viewer{background:#374151;border-radius:12px;min-height:480px;display:flex;flex-direction:column;}
.pdf-top{background:#1F2937;border-radius:12px 12px 0 0;padding:9px 14px;display:flex;align-items:center;gap:10px;}
.pdf-body{flex:1;display:flex;align-items:center;justify-content:center;color:#6B7280;padding:32px;text-align:center;}

/* INFO ROWS */
.irow{display:flex;justify-content:space-between;padding:6px 0;font-size:13px;}
.ilabel{color:var(--text2);}
.ival{font-weight:600;text-align:right;max-width:60%;}
.isect h4{font-size:11px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:.4px;margin-bottom:10px;padding-bottom:7px;border-bottom:1px solid var(--border);}

/* EDUCATION */
.art-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:18px;}
.art-card{background:#fff;border-radius:var(--rc);padding:18px;box-shadow:var(--shadow);cursor:pointer;transition:transform .12s;}
.art-card:hover{transform:translateY(-2px);}
.art-icon{width:44px;height:44px;border-radius:11px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:10px;}
.art-title{font-size:14px;font-weight:700;margin-bottom:6px;}
.art-prev{font-size:12.5px;color:var(--text2);line-height:1.6;}

/* FORM PAGE */
.form-page{background:#fff;border-radius:var(--rc);padding:26px;box-shadow:var(--shadow);}

/* FINANCIAL */
.fin-row{display:flex;justify-content:space-between;padding:7px 0;font-size:13px;}
.fin-total{font-size:15px;font-weight:700;border-top:2px solid var(--border);padding-top:9px;margin-top:3px;}

/* LOGIN */
.login-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--bg);}
.login-box{background:#fff;border-radius:var(--rc);padding:38px;width:400px;box-shadow:var(--shadow);}
.l-brand{font-size:19px;font-weight:700;color:var(--green);}
.l-sub{font-size:12px;color:var(--text2);margin:4px 0 28px;}
.l-label{font-size:13px;font-weight:600;color:var(--text);margin-bottom:5px;display:block;}
.l-input{width:100%;padding:10px 13px;border:1px solid var(--border);border-radius:var(--ri);font-family:'Inter',sans-serif;font-size:14px;outline:none;margin-bottom:14px;}
.l-input:focus{border-color:var(--green);}
.l-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;}
.l-check{display:flex;align-items:center;gap:7px;font-size:13px;color:var(--text2);}
.l-btn{width:100%;padding:12px;background:var(--green);color:#fff;border:none;border-radius:var(--rb);font-family:'Inter',sans-serif;font-size:14px;font-weight:600;cursor:pointer;}
.l-btn:hover{background:#1B5E20;}

/* CONFIRM MODAL */
.conf-icon{width:56px;height:56px;border-radius:50%;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;font-size:26px;}

/* TOAST */
#toast{position:fixed;bottom:24px;right:24px;background:#1F2937;color:#fff;padding:13px 18px;border-radius:10px;font-size:13px;font-weight:500;z-index:9999;display:none;align-items:center;gap:8px;box-shadow:0 8px 24px rgba(0,0,0,.18);max-width:360px;}

/* chart card */
.chart-card{background:#fff;border-radius:var(--rc);padding:18px;box-shadow:var(--shadow);}

/* notes */
.notes-ta{width:100%;border:1px solid var(--border);border-radius:var(--ri);padding:9px 12px;font-family:'Inter',sans-serif;font-size:13px;resize:vertical;min-height:76px;outline:none;}
.notes-ta:focus{border-color:var(--green);}

.fw6{font-weight:600;}
.fs11{font-size:11px;}
.tc-g{color:var(--green);font-weight:600;}
.tc-r{color:#DC2626;font-weight:600;}
.tc-2{color:var(--text2);}
.rx-badge{display:inline-flex;align-items:center;background:#EFF6FF;color:#1D4ED8;border:1px solid #BFDBFE;padding:2px 7px;border-radius:4px;font-size:10px;font-weight:700;}

/* Scrollbar */
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-thumb{background:#D1D5DB;border-radius:3px;}
</style>
</head>
<body>

<!-- LOGIN -->
<div id="loginPage" class="login-wrap">
  <div class="login-box">
    <div class="l-brand">🏥 Medisync Admin</div>
    <div class="l-sub">Login to the Pharmacy Management Portal</div>
    <label class="l-label">ID Admin</label>
    <input class="l-input" id="admLoginId" type="text" placeholder="A0001" value="A0001">
    <label class="l-label" style="display:flex;justify-content:space-between;"><span>Password</span><a href="#" style="font-size:12px;color:var(--green);font-weight:400;">Forget password?</a></label>
    <input class="l-input" id="admLoginPass" type="password" placeholder="Password">
    <div class="l-row"><label class="l-check"><input type="checkbox" checked> Remember me on this device</label></div>
    <button class="l-btn" onclick="doAdminLogin()">Login</button>
    <div id="admLoginErr" style="display:none;margin-top:10px;font-size:12.5px;color:#DC2626;font-weight:600;"></div>
    <div style="text-align:center;font-size:12px;color:var(--text2);margin-top:16px;">Need help? <a href="#" style="color:var(--green);">Contact IT Support</a></div>
  </div>
</div>

<!-- APP -->
<div id="app" style="display:none;">

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="s-logo">
    <div class="s-brand">🏥 Medisync Admin</div>
    <div class="s-sub">Regional Pharmacy Center</div>
  </div>
  <nav class="s-nav">
    <div class="ni active" onclick="go('dashboard',0)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/></svg>Dashboard</div>
    <div class="ni" onclick="go('inventory',1)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" stroke-width="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke-width="2"/></svg>Inventory</div>
    <div class="ni" onclick="go('transactions',2)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-width="2"/></svg>Transactions</div>
    <div class="ni" onclick="go('prescriptions',3)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6M9 16h6M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z" stroke-width="2"/></svg>Prescription Verification</div>
    <div class="ni" onclick="go('reports',4)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-width="2"/></svg>Reports</div>
    <div class="ni" onclick="go('education',5)"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z" stroke-width="2"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" stroke-width="2"/></svg>Education</div>
  </nav>
</div>

<!-- HEADER -->
<div class="header">
  <div class="searchbar">
    <svg width="15" height="15" fill="none" stroke="#9CA3AF" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke-width="2"/></svg>
    <input type="text" placeholder="Search medicines, batches, or staff...">
  </div>
  <div class="h-right">
    <button class="nbtn"><svg width="17" height="17" fill="none" stroke="#374151" viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" stroke-width="2"/></svg><span class="nbadge">3</span></button>
    <div class="uinfo"><div><div class="urole">ADMINISTRATOR</div><div class="uname" id="adminNameDisplay">Admin</div></div><div class="avatar" id="adminAvatar">A</div></div>
    <button class="nbtn" title="Logout" onclick="doAdminLogout()" style="font-size:11px;font-weight:700;color:#DC2626;">Logout</button>
  </div>
</div>

<div class="main">

<!-- DASHBOARD -->
<div id="p-dashboard" class="page active">
  <div class="pheader"><div><div class="ptitle">Dashboard Overview</div><div class="psub">Real-time status for Regional Pharmacy Center</div></div></div>
  <div class="kpi-row">
    <div class="kpi" style="flex-direction:row;align-items:center;gap:14px;min-height:90px;">
      <div style="width:46px;height:46px;border-radius:12px;background:#DBEAFE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="22" height="22" fill="none" stroke="#2563EB" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z" fill="#2563EB" stroke="none"/></svg>
      </div>
      <div><div class="kpi-label">TOTAL SALES</div><div class="kpi-val" id="kpi-sales" style="font-size:22px;color:#111827;">Rp 0</div></div>
    </div>
    <div class="kpi" style="flex-direction:row;align-items:center;gap:14px;min-height:90px;">
      <div style="width:46px;height:46px;border-radius:12px;background:#FEF9C3;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 2L2 19h20L12 2z" fill="#CA8A04"/><path d="M12 9v5M12 16.5v.5" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
      </div>
      <div><div class="kpi-label">TOTAL OBAT</div><div class="kpi-val" id="kpi-totalobat" style="font-size:22px;color:#111827;">0</div></div>
    </div>
    <div class="kpi" style="flex-direction:row;align-items:center;gap:14px;min-height:90px;">
      <div style="width:46px;height:46px;border-radius:12px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M12 2L2 19h20L12 2z" fill="#DC2626"/><path d="M12 9v5M12 16.5v.5" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
      </div>
      <div>
        <div class="kpi-label">STOK MENIPIS</div>
        <div class="kpi-val" id="kpi-lowstock" style="font-size:22px;color:#DC2626;">0</div>
        <div style="font-size:10.5px;color:#DC2626;font-weight:600;">Perlu segera direstock</div>
      </div>
    </div>
    <div class="kpi" style="flex-direction:row;align-items:center;gap:14px;min-height:90px;">
      <div style="width:46px;height:46px;border-radius:12px;background:#DCFCE7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="22" height="22" fill="none" stroke="#16A34A" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/></svg>
      </div>
      <div><div class="kpi-label">TOTAL CUSTOMER</div><div class="kpi-val" id="kpi-customers" style="font-size:22px;color:#111827;">0</div></div>
    </div>
  </div>
  <div class="dash-grid">
    <div>
      <div class="card" style="margin-bottom:18px;">
        <div class="ch" style="justify-content:space-between;align-items:center;">
          <span class="ctitle">Obat Terlaris (Top Selling)</span>
          <div style="display:flex;gap:8px;align-items:center;">
            <select id="topSellMetric" onchange="renderTopSellChart()" style="padding:5px 10px;border:1px solid var(--border);border-radius:8px;font-size:12px;outline:none;font-family:'Inter',sans-serif;background:#fff;">
              <option value="qty">Jumlah Terjual (Unit)</option>
              <option value="revenue">Pendapatan (Rp)</option>
            </select>
            <select id="topSellPeriod" style="padding:5px 10px;border:1px solid var(--border);border-radius:8px;font-size:12px;outline:none;font-family:'Inter',sans-serif;background:#fff;">
              <option>This Month</option>
              <option>Last Month</option>
            </select>
          </div>
        </div>
        <div style="padding:16px 18px 18px;"><div style="position:relative;height:200px;"><canvas id="topSellChart"></canvas></div></div>
      </div>
      <div class="card">
        <div class="ch"><span class="ctitle">Inventory Preview</span></div>
        <div class="tbl-wrap">
          <table style="table-layout:fixed;">
            <colgroup><col style="width:28%"><col style="width:18%"><col style="width:16%"><col style="width:20%"><col style="width:18%"></colgroup>
            <thead><tr><th>Medicine Name</th><th>Batch</th><th>Current Stock</th><th>Status</th><th>Expired Date</th></tr></thead>
            <tbody>
              <tr><td><div class="fw6" style="font-size:13px;">Amoxicillin 500mg <span style="color:#DC2626;font-size:11px;">●</span></div><div class="fs11 tc-2">Antibiotic</div></td><td style="font-size:12px;">#KF07-3AM</td><td style="font-weight:700;color:#DC2626;">12 units</td><td><span class="badge b-red" style="font-size:10.5px;">EXPIRED</span><div class="fs11 tc-2">2 days ago</div></td><td style="font-size:12px;">Oct 24, 2025</td></tr>
              <tr><td><div class="fw6" style="font-size:13px;">Promag</div><div class="fs11 tc-2">Antasida</div></td><td style="font-size:12px;">#KF07-6PM</td><td style="font-weight:700;color:#DC2626;">12 units</td><td><span class="badge b-red" style="font-size:10.5px;">EXPIRED</span><div class="fs11 tc-2">2 days ago</div></td><td style="font-size:12px;">Oct 24, 2025</td></tr>
              <tr><td><div class="fw6" style="font-size:13px;">Insulin</div><div class="fs11 tc-2">Antidiabetes</div></td><td style="font-size:12px;">#KF07-4GI</td><td style="font-weight:700;color:#DC2626;">12 units</td><td><span class="badge b-red" style="font-size:10.5px;">EXPIRED</span><div class="fs11 tc-2">2 days ago</div></td><td style="font-size:12px;">Oct 24, 2025</td></tr>
              <tr><td><div class="fw6" style="font-size:13px;">Ibuprofen 200mg</div><div class="fs11 tc-2">Pain Relief</div></td><td style="font-size:12px;">#KF07-2IB</td><td style="font-weight:700;">450 units</td><td><span class="badge b-yellow" style="font-size:10.5px;">EXPIRED SOON</span><div class="fs11 tc-2">1 month left</div></td><td style="font-size:12px;">Oct 24, 2025</td></tr>
              <tr><td><div class="fw6" style="font-size:13px;">Paracetamol</div><div class="fs11 tc-2">Antipiretik</div></td><td style="font-size:12px;">#KF07-PAC</td><td style="font-weight:700;">0</td><td><span class="badge b-gray" style="font-size:10.5px;">OUT OF STOCK</span></td><td style="font-size:12px;color:var(--text2);">-</td></tr>
            </tbody>
          </table>
        </div>
        <button class="view-all" onclick="go('inventory',1)">View Complete Inventory List →</button>
      </div>
    </div>
    <div class="card">
      <div class="ch"><span class="ctitle">Notification Activity</span><svg width="15" height="15" fill="none" stroke="#9CA3AF" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path d="M12 8v4M12 16h.01" stroke-width="2" stroke-linecap="round"/></svg></div>
      <div class="notif-list">
        <div class="ni-item" style="display:flex;gap:10px;align-items:flex-start;">
          <div style="width:30px;height:30px;border-radius:8px;background:#DCFCE7;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
            <svg width="14" height="14" fill="none" stroke="#16A34A" viewBox="0 0 24 24"><path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" stroke-width="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke-width="2"/></svg>
          </div>
          <div><div class="ni-type" style="color:#15803D;">New Inventory Received</div><div class="ni-detail">Batch #KF04-V89 (Paracetamol)<br>checked in by Dr. Sarah</div><div class="ni-time">2 minutes ago</div></div>
        </div>
        <div class="ni-item" style="display:flex;gap:10px;align-items:flex-start;">
          <div style="width:30px;height:30px;border-radius:8px;background:#FEF9C3;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M12 2L2 19h20L12 2z" fill="#CA8A04"/><path d="M12 9v4M12 15.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
          </div>
          <div><div class="ni-type" style="color:#D97706;">Expired Soon Alert</div><div class="ni-detail">Insulin reached threshold<br>level at Batch #KF07-4GI</div><div class="ni-time">45 minutes ago</div></div>
        </div>
        <div class="ni-item" style="display:flex;gap:10px;align-items:flex-start;">
          <div style="width:30px;height:30px;border-radius:8px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M12 2L2 19h20L12 2z" fill="#DC2626"/><path d="M12 9v4M12 15.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
          </div>
          <div><div class="ni-type" style="color:#DC2626;">Critical Stock Alert</div><div class="ni-detail">Promag reached threshold level<br>at Batch #KF07-6PM</div><div class="ni-time">50 minutes ago</div></div>
        </div>
        <div class="ni-item" style="display:flex;gap:10px;align-items:flex-start;">
          <div style="width:30px;height:30px;border-radius:8px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M12 2L2 19h20L12 2z" fill="#DC2626"/><path d="M12 9v4M12 15.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
          </div>
          <div><div class="ni-type" style="color:#DC2626;">Critical Stock Alert</div><div class="ni-detail">Amoxicillin reached threshold<br>level at Batch #KF07-3AM</div><div class="ni-time">55 minutes ago</div></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- INVENTORY LIST -->
<div id="p-inventory" class="page">
  <div class="pheader">
    <div><div class="ptitle">Medicine Inventory</div><div class="psub">Manage stock levels</div></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button class="btn btn-o btn-sm" onclick="toast('📊 File Excel disiapkan...')">
        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" stroke-width="2"/></svg>Export Excel
      </button>
      <button class="btn btn-p btn-sm" onclick="go('inv-create',1)">+ Add New Medicine</button>
    </div>
  </div>
  <div class="fbar">
    <input type="text" placeholder="Search medicine..." style="width:240px;" oninput="filterInv(this.value)">
    <input type="date">
    <select onchange="filterInvStatus(this.value)">
      <option value="">All Status</option>
      <option>Available</option><option>Expired</option><option>Expired Soon</option><option>Out of Stock</option>
    </select>
  </div>
  <div class="card">
    <div class="tbl-wrap">
      <table style="table-layout:fixed;">
        <colgroup><col style="width:22%"><col style="width:14%"><col style="width:15%"><col style="width:14%"><col style="width:17%"><col style="width:18%"></colgroup>
        <thead><tr><th>Medicine Name</th><th>Category</th><th>Batch</th><th>Stock</th><th>Status</th><th>Expired Date</th></tr></thead>
        <tbody id="invTbody"></tbody>
      </table>
    </div>
    <div class="pagi" id="invPagi"></div>
  </div>
</div>

<!-- INVENTORY DETAIL -->
<div id="p-inv-detail" class="page">
  <div class="bc"><span onclick="go('inventory',1)">Inventory</span> › Medicine Detail</div>
  <div class="det-layout">
    <div>
      <div style="margin-bottom:14px;">
        <div style="font-size:20px;font-weight:700;margin-bottom:8px;">Amoxicillin 500mg Tablets</div>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <span class="fs11 tc-2">SKU: BTCH-2024-001 • Batch ID: AMX-99</span>
          <span class="badge b-blue">ANTIBIOTIC PRESCRIPTION</span>
          <span class="rx-badge">Rx</span>
        </div>
      </div>
      <div style="font-size:13.5px;line-height:1.75;color:var(--text2);">A penicillin-type antibiotic used to treat a wide variety of bacterial infections. It works by stopping the growth of bacteria. This antibiotic treats only bacterial infections; it will not work for viral infections (such as common cold, flu).</div>
      <div class="sec-title first" style="margin-top:18px;">Stock Parameters</div>
      <div class="srow"><span class="tc-2">Min. Stock Level</span><span class="fw6">10 Units</span></div>
      <div class="srow"><span class="tc-2">Current Stock</span><span class="fw6">12 Units</span></div>
      <div class="sec-title">Composition</div>
      <div class="comp-item"><div class="fw6" style="font-size:13px;">Amoxicillin Trihydrate</div><div class="fs11 tc-2">Active Pharmaceutical Ingredient (API)</div></div>
      <div class="comp-item"><div class="fw6" style="font-size:13px;">Magnesium Stearate</div><div class="fs11 tc-2">Excipient / Binder</div></div>
      <div class="sec-title">Usage &amp; Dosage</div>
      <div style="font-size:13px;color:var(--text2);line-height:1.7;">Typically administered every 8–12 hours. Complete full course even if symptoms disappear.</div>
      <div class="sec-title">Penicillin Allergy Alert</div>
      <div class="allergy"><div class="allergy-title">⚠ Penicillin Allergy Alert</div><div style="font-size:13px;color:#7F1D1D;line-height:1.65;">Contraindicated for patients with a known hypersensitivity to penicillin. Cross-sensitivity with cephalosporins may occur. Monitor for signs of anaphylaxis during initial administration.</div></div>
    </div>
    <div>
      <div class="card-p">
        <div style="margin-bottom:14px;"><div class="fs11 tc-2 fw6" style="margin-bottom:4px;text-transform:uppercase;letter-spacing:.4px;">Expiry Date</div><div style="font-size:15px;font-weight:700;color:#DC2626;">Oct 24, 2025</div></div>
        <div style="margin-bottom:14px;"><div class="fs11 tc-2 fw6" style="margin-bottom:4px;text-transform:uppercase;letter-spacing:.4px;">Purchase Price</div><div style="font-size:15px;font-weight:700;">Rp 5.000</div></div>
        <div style="margin-bottom:14px;"><div class="fs11 tc-2 fw6" style="margin-bottom:4px;text-transform:uppercase;letter-spacing:.4px;">Status</div><span class="badge b-red">Expired</span></div>
        <div style="margin-bottom:14px;"><div class="fs11 tc-2 fw6" style="margin-bottom:4px;text-transform:uppercase;letter-spacing:.4px;">Current Stock</div><div style="font-size:15px;font-weight:700;">12 Units</div></div>
        <div style="display:flex;flex-direction:column;gap:9px;margin-top:18px;">
          <button class="btn btn-p" onclick="showM('refillM')">Order Refill</button>
          <button class="btn btn-o" onclick="go('inv-edit',1)">Edit Details</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- INVENTORY CREATE -->
<div id="p-inv-create" class="page">
  <div class="bc"><span onclick="go('inventory',1)">Inventory</span> › Add New Medicine</div>
  <form id="inv-create-form" class="form-page" onsubmit="return submitCreateObat(event)">
    <div style="font-size:16px;font-weight:700;margin-bottom:4px;">Register a New Pharmaceutical Item</div>
    <div style="font-size:13px;color:var(--text2);margin-bottom:22px;">Register a new pharmaceutical item into the central inventory.</div>
    <div class="frow"><div class="fg"><label>Medicine Name *</label><input type="text" id="c-nama_obat" placeholder="e.g. Paracetamol 500mg Tablets"></div><div class="fg"><label>Category *</label><select id="c-id_kategori"><option value="">Select category</option></select></div></div>
    <div class="frow"><div class="fg"><label>Batch *</label><input type="text" id="c-batch" placeholder="BTCH-2024-001"></div><div class="fg"><label>Initial Stock Quantity</label>
<input type="number" id="c-stok" placeholder="0" min="0"></div></div>
    <div class="frow"><div class="fg"><label>Minimum Stock Level</label>
<input type="number" id="c-stok_minimum" placeholder="0"></div>
<div class="fg">
    <label>Purchase Price (per unit)</label>
    <input type="number" id="c-harga" placeholder="0">
</div></div>
    <div class="frow">
      <div class="fg"><label>Perlu Resep?</label><select id="c-perlu_resep"><option value="tidak">Tidak (Obat Bebas)</option><option value="ya">Ya (Obat Keras)</option></select></div>
      <div class="fg"><label>Peringatan</label><select id="c-peringatan"><option value="aman">Aman</option><option value="keras">Keras</option><option value="alergi">Alergi</option></select></div>
    </div>
    <div class="frow"><div class="fg"><label>Expiry Date *</label>
<input type="date" id="c-tanggal_expired"></div><div class="fg"><label>Foto Obat</label><input type="file" id="c-foto_obat" accept="image/*"></div></div>
    <div class="fg"><label>Description</label>
<textarea rows="4" id="c-deskripsi" placeholder="Describe the medicine..."></textarea></div>
    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
      <button type="button" class="btn btn-o" onclick="go('inventory',1)">Cancel</button>
    <button type="submit" class="btn btn-p">Add Medicine</button>
  </div>
  </form>
  </div>
</div>

<!-- INVENTORY EDIT -->
<div id="p-inv-edit" class="page">
  <div class="bc"><span onclick="go('inventory',1)">Inventory</span> › <span onclick="go('inv-detail',1)" id="editBcName">Medicine</span> › Edit</div>
 <form id="inv-edit-form" class="form-page" onsubmit="return submitEditObat(event)">
    <div style="font-size:16px;font-weight:700;margin-bottom:22px;">Edit Medicine Details</div>
    <div class="frow"><div class="fg"><label>Medicine Name</label><input type="text" id="e-nama_obat"></div><div class="fg"><label>Category</label><select id="e-id_kategori"></select></div></div>
    <div class="frow"><div class="fg"><label>Batch</label><input type="text" id="e-batch"></div><div class="fg"><label>Current Stock</label><input type="number" id="e-stok"></div></div>
    <div class="frow"><div class="fg"><label>Minimum Stock Level</label><input type="number" id="e-stok_minimum"></div><div class="fg"><label>Purchase Price</label><input type="number" id="e-harga"></div></div>
    <div class="frow">
      <div class="fg"><label>Perlu Resep?</label><select id="e-perlu_resep"><option value="tidak">Tidak (Obat Bebas)</option><option value="ya">Ya (Obat Keras)</option></select></div>
      <div class="fg"><label>Peringatan</label><select id="e-peringatan"><option value="aman">Aman</option><option value="keras">Keras</option><option value="alergi">Alergi</option></select></div>
    </div>
    <div class="fg"><label>Expiry Date</label><input type="date" id="e-tanggal_expired"></div>
    <div class="fg"><label>Foto Obat (kosongkan jika tidak diganti)</label><input type="file" id="e-foto_obat" accept="image/*"></div>
    <div class="fg"><label>Description</label><textarea rows="4" id="e-deskripsi"></textarea></div>
    <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
      <button type="button" class="btn btn-o" onclick="go('inv-detail',1)">Cancel</button>
      <button type="submit" class="btn btn-p">Save Changes</button>
    </div>
  </form>
</div>

<!-- TRANSACTIONS -->
<div id="p-transactions" class="page">
  <div class="pheader">
    <div><div class="ptitle">Transaction History</div><div class="psub">Review sales records and verify pending prescriptions</div></div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;"><input type="date" style="padding:8px 12px;border:1px solid var(--border);border-radius:var(--ri);font-size:13px;outline:none;"><button class="btn btn-o btn-sm">Export CSV</button></div>
  </div>
  <div class="stat-grid" style="grid-template-columns:repeat(2,1fr);">
    <div class="stat-card"><div class="stat-label">Total Revenue Today</div><div class="stat-val">Rp 12.450.000</div><div class="stat-up">↑ +12.5% from yesterday</div></div>
    <div class="stat-card"><div class="stat-label">Number of Transactions</div><div class="stat-val">148</div><div class="stat-dn">↓ -2% from yesterday</div></div>
  </div>
  <div class="card">
    <div class="tbl-wrap">
      <table style="table-layout:fixed;min-width:860px;">
        <colgroup><col style="width:100px"><col style="width:110px"><col style="width:200px"><col style="width:130px"><col style="width:100px"><col style="width:100px"><col style="width:120px"><col style="width:90px"></colgroup>
        <thead><tr><th>Trx ID</th><th>Patient</th><th>Medicine / Qty</th><th>Date &amp; Time</th><th>Unit Price</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
        <tbody id="txnTbody"></tbody>
      </table>
    </div>
    <div class="pagi" id="txnPagi"></div>
  </div>
</div>

<!-- TXN DETAIL -->
<div id="p-txn-detail" class="page">
  <div class="bc"><span onclick="go('transactions',2)">Transactions</span> › Transaction Detail</div>
  <div class="card-p">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:22px;flex-wrap:wrap;gap:10px;">
      <div><div style="font-size:18px;font-weight:700;">#TRN 5501</div><div style="font-size:13px;color:var(--text2);">27 Aug 2020 • 11:27 AM</div></div>
      <span class="badge b-yellow" style="font-size:12px;">Pending</span>
    </div>
    <div class="frow" style="margin-bottom:18px;">
      <div><div class="fs11 tc-2 fw6" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;">Patient</div><div class="fw6">Linda Morrison</div><div class="fs11 tc-2">Walk-in patient</div></div>
      <div><div class="fs11 tc-2 fw6" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;">Payment</div><div class="fw6">BCA ****4211</div><div class="fs11 tc-2">Bank Transfer</div></div>
    </div>
    <div class="sec-title first">Items</div>
    <div class="tbl-wrap"><table><thead><tr><th>Medicine</th><th>Qty</th><th>Unit Price</th><th>Subtotal</th></tr></thead>
    <tbody>
      <tr><td>Amoxicillin 500mg</td><td>1 strip</td><td>Rp 10.000</td><td>Rp 10.000</td></tr>
      <tr><td>Paracetamol</td><td>1 strip</td><td>Rp 5.000</td><td>Rp 5.000</td></tr>
      <tr><td>Vitamin C 1000mg</td><td>1 bottle</td><td>Rp 10.000</td><td>Rp 10.000</td></tr>
    </tbody></table></div>
    <div style="margin-top:16px;border-top:1px solid var(--border);padding-top:14px;max-width:300px;margin-left:auto;">
      <div class="fin-row"><span class="tc-2">Subtotal</span><span class="fw6">Rp 25.000</span></div>
      <div class="fin-row"><span class="tc-2">Tax (10%)</span><span class="fw6">Rp 2.500</span></div>
      <div class="fin-row fin-total"><span>Total</span><span style="color:var(--green)">Rp 27.500</span></div>
    </div>
  </div>
</div>

<!-- PRESCRIPTIONS -->
<div id="p-prescriptions" class="page">
  <div class="pheader">
    <div><div class="ptitle">Prescription Verification</div><div class="psub">Review and manage prescription validation records.</div></div>
    <div style="display:flex;gap:10px;"><button class="btn btn-o btn-sm">Export Report</button><button class="btn btn-o btn-sm">Reset</button></div>
  </div>
  <div class="fbar">
    <select><option>All Status</option><option>Approved</option><option>Pending</option><option>Rejected</option></select>
    <input type="date" style="width:145px;">
    <span class="tc-2" style="font-size:12px;">to</span>
    <input type="date" style="width:145px;">
  </div>
  <div class="card">
    <div class="tbl-wrap">
      <table style="table-layout:fixed;min-width:700px;">
        <colgroup><col style="width:110px"><col style="width:150px"><col style="width:160px"><col style="width:160px"><col style="width:100px"><col style="width:120px"></colgroup>
        <thead><tr><th>Request ID</th><th>Patient Name</th><th>Physician</th><th>Medicine</th><th>Status</th><th>Date Submitted</th></tr></thead>
        <tbody id="rxTbody"></tbody>
      </table>
    </div>
    <div class="pagi" id="rxPagi"></div>
  </div>
</div>

<!-- PRESCRIPTION DETAIL -->
<div id="p-rx-detail" class="page">
  <div class="bc"><span onclick="go('prescriptions',3)">Prescription Verification</span> › Detail Verification</div>
  <div class="rx-layout">
    <div>
      <div class="pdf-viewer">
        <div class="pdf-top"><span style="color:#E5E7EB;font-size:13px;font-weight:600;">RX-99021.pdf</span><span style="margin-left:auto;color:#9CA3AF;font-size:12px;">Page 1 / 1</span></div>
        <div class="pdf-body">
          <div>
            <svg width="52" height="52" fill="none" stroke="#6B7280" viewBox="0 0 24 24" style="margin-bottom:10px;"><path d="M9 12h6M9 16h6M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z" stroke-width="1.5"/></svg>
            <div style="color:#9CA3AF;font-size:13px;font-weight:600;">RX-99021.pdf</div>
            <div style="margin-top:14px;background:#1F2937;border-radius:8px;padding:14px;text-align:left;min-width:200px;">
              <div style="color:#E5E7EB;font-size:11px;font-weight:700;margin-bottom:8px;letter-spacing:.5px;">PRESCRIPTION</div>
              <div style="color:#9CA3AF;font-size:12px;margin-bottom:3px;">Patient: John Wick</div>
              <div style="color:#9CA3AF;font-size:12px;margin-bottom:3px;">Dr: Amelia Vance, MD</div>
              <div style="color:#9CA3AF;font-size:12px;margin-bottom:8px;">Date: Oct 22, 2023</div>
              <div style="color:#D1FAE5;font-size:12px;margin-bottom:2px;">Rx: Amoxicillin 500mg</div>
              <div style="color:#9CA3AF;font-size:12px;">Sig: 1 cap TID × 7 days</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div>
      <div class="card-p">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
          <div style="font-size:12px;font-weight:700;letter-spacing:.4px;">PENDING VERIFICATION</div>
          <span class="badge b-yellow">Pending</span>
        </div>
        <div class="isect" style="margin-bottom:16px;"><h4>Patient Information</h4>
          <div class="irow"><span class="ilabel">Prescription ID</span><span class="ival">RX-99021</span></div>
          <div class="irow"><span class="ilabel">Full Name</span><span class="ival">John Wick</span></div>
          <div class="irow"><span class="ilabel">Date of Birth</span><span class="ival">May 12, 1985 (38y)</span></div>
          <div class="irow"><span class="ilabel">Submitted</span><span class="ival" style="font-size:12px;">Oct 24, 2023 • 14:32</span></div>
          <div class="irow"><span class="ilabel">Insurance</span><span class="ival" style="font-size:12px;">MED 882-901-QX <span class="badge b-green" style="font-size:10px;">ACTIVE</span></span></div>
        </div>
        <div class="isect" style="margin-bottom:16px;"><h4>Doctor Information</h4>
          <div class="irow"><span class="ilabel">Physician</span><span class="ival" style="font-size:12px;">Dr. Amelia Vance, MD</span></div>
          <div class="irow"><span class="ilabel">Facility</span><span class="ival" style="font-size:12px;">Northside Cardiology</span></div>
          <div class="irow"><span class="ilabel">Rx Date</span><span class="ival">Oct 22, 2023</span></div>
          <div class="irow"><span class="ilabel">License</span><span class="ival" style="font-size:12px;">NPI: 9210045582</span></div>
        </div>
        <div style="margin-bottom:14px;"><div class="fs11 fw6 tc-2" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px;">Pharmacist Verification Notes</div><textarea class="notes-ta" placeholder="Add internal notes regarding verification details..."></textarea></div>
        <div style="display:flex;gap:8px;">
          <button class="btn btn-p" style="flex:1;" onclick="showM('approveM')">Approve</button>
          <button class="btn btn-d" style="flex:1;" onclick="showM('rejectM')">Reject with Notes</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- REPORTS -->
<div id="p-reports" class="page">
  <div class="pheader">
    <div><div class="ptitle">Sales &amp; Revenue Reports</div><div class="psub">Detailed breakdown of pharmacy performance and payment distributions.</div></div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--border);border-radius:var(--ri);padding:7px 12px;">
        <svg width="13" height="13" fill="none" stroke="#6B7280" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2"/><path d="M16 2v4M8 2v4M3 10h18" stroke-width="2"/></svg>
        <input type="date" value="2023-10-01" style="border:none;outline:none;font-size:12px;font-family:'Inter',sans-serif;color:var(--text);background:transparent;">
      </div>
      <span style="font-size:12px;color:var(--text2);">to</span>
      <div style="display:flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--border);border-radius:var(--ri);padding:7px 12px;">
        <svg width="13" height="13" fill="none" stroke="#6B7280" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2"/><path d="M16 2v4M8 2v4M3 10h18" stroke-width="2"/></svg>
        <input type="date" value="2023-10-31" style="border:none;outline:none;font-size:12px;font-family:'Inter',sans-serif;color:var(--text);background:transparent;">
      </div>
      <button class="btn btn-p btn-sm" style="display:flex;align-items:center;gap:5px;">
        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" stroke-width="2"/></svg>
        Export Excel
      </button>
    </div>
  </div>
  <div class="stat-grid">
    <div class="stat-card" style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div>
        <div class="stat-label">TOTAL REVENUE</div>
        <div class="stat-val" style="font-size:20px;">Rp124,800.00</div>
        <div class="stat-up">↑ 8.4% for selected date range</div>
      </div>
      <div style="width:38px;height:38px;border-radius:10px;background:#DCFCE7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" fill="none" stroke="#16A34A" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2" stroke-width="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2" stroke-width="2"/></svg>
      </div>
    </div>
    <div class="stat-card" style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div>
        <div class="stat-label">TRANSACTIONS</div>
        <div style="display:flex;align-items:center;gap:8px;margin:4px 0;">
          <div class="stat-val">2,415</div>
          <span class="badge b-green" style="font-size:11px;">TOTAL</span>
        </div>
        <div class="stat-nu">78 average daily orders</div>
      </div>
      <div style="width:38px;height:38px;border-radius:10px;background:#DBEAFE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" fill="none" stroke="#2563EB" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-width="2"/></svg>
      </div>
    </div>
    <div class="stat-card" style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div>
        <div class="stat-label">TOP CATEGORY</div>
        <div class="stat-val" style="font-size:16px;margin:4px 0;">Antibiotics</div>
        <div class="stat-nu">32.4% of total sales volume</div>
      </div>
      <div style="width:38px;height:38px;border-radius:10px;background:#DCFCE7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" fill="none" stroke="#16A34A" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-width="2"/></svg>
      </div>
    </div>
  </div>
  <div style="display:grid;grid-template-columns:minmax(0,6fr) minmax(0,4fr);gap:16px;margin-bottom:20px;">
    <div class="chart-card">
      <div style="font-size:13px;font-weight:700;margin-bottom:14px;">Revenue Trend (October 2023)</div>
      <div style="position:relative;height:190px;"><canvas id="revChart"></canvas></div>
    </div>
    <div class="chart-card">
      <div style="font-size:13px;font-weight:700;margin-bottom:3px;">Digital Payment Methods</div>
      <div style="font-size:12px;color:var(--text2);margin-bottom:12px;">Share of total transaction volume</div>
      <div style="position:relative;height:155px;display:flex;align-items:center;justify-content:center;">
        <canvas id="payChart" style="max-width:155px;max-height:155px;"></canvas>
        <div style="position:absolute;text-align:center;pointer-events:none;">
          <div style="font-size:18px;font-weight:700;color:var(--text);">100%</div>
          <div style="font-size:10px;color:var(--text2);font-weight:600;letter-spacing:.3px;">VOLUME</div>
        </div>
      </div>
      <div style="display:flex;flex-direction:column;gap:6px;margin-top:12px;">
        <div style="display:flex;align-items:center;justify-content:space-between;font-size:12.5px;">
          <span style="display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;border-radius:50%;background:#2E7D32;display:inline-block;"></span>M-Banking</span>
          <span style="font-weight:600;">65%</span>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;font-size:12.5px;">
          <span style="display:flex;align-items:center;gap:6px;"><span style="width:10px;height:10px;border-radius:50%;background:#A5D6A7;display:inline-block;"></span>E-Wallet</span>
          <span style="font-weight:600;">35%</span>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="ch"><span class="ctitle">Procurement History</span></div>
    <div class="tbl-wrap">
      <table style="table-layout:fixed;">
        <colgroup><col style="width:22%"><col style="width:18%"><col style="width:22%"><col style="width:20%"><col style="width:18%"></colgroup>
        <thead><tr><th>Supplier Name</th><th>Procurement Date</th><th>Invoice No.</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
          <tr style="cursor:pointer;" onclick="go('proc-detail',4)"><td class="fw6">Kimia Farma Trading</td><td>Oct 28, 2023</td><td style="font-size:12px;">#KF16-2023-091</td><td class="fw6">Rp6.452.250</td><td><span class="badge b-green">RECEIVED</span></td></tr>
          <tr style="cursor:pointer;" onclick="go('proc-detail',4)"><td class="fw6">Kalbe Farma Tbk.</td><td>Oct 20, 2023</td><td style="font-size:12px;">#KF16-2023-088</td><td class="fw6">Rp250.000</td><td><span class="badge b-blue">IN TRANSIT</span></td></tr>
          <tr style="cursor:pointer;" onclick="go('proc-detail',4)"><td class="fw6">Pharos Indonesia</td><td>Oct 15, 2023</td><td style="font-size:12px;">#KF16-2023-085</td><td class="fw6">Rp120.000</td><td><span class="badge b-green">RECEIVED</span></td></tr>
          <tr style="cursor:pointer;" onclick="go('proc-detail',4)"><td class="fw6">Kimia Farma Trading</td><td>Oct 10, 2023</td><td style="font-size:12px;">#KF16-2023-091</td><td class="fw6">Rp120.000</td><td><span class="badge b-green">RECEIVED</span></td></tr>
        </tbody>
      </table>
    </div>
    <div class="pagi"><button class="pbtn">‹ Prev</button><button class="pbtn active">1</button><button class="pbtn">2</button><button class="pbtn">Next ›</button></div>
  </div>
</div>

<!-- PROCUREMENT DETAIL -->
<div id="p-proc-detail" class="page">
  <div class="bc"><span onclick="go('reports',4)">Reports</span> › Procurement Detail</div>
  <div style="font-size:18px;font-weight:700;margin-bottom:18px;">Procurement Detail: #KF162023091</div>
  <div class="proc-layout">
    <div>
      <div class="card-p" style="margin-bottom:16px;">
        <div class="sec-title first">Supplier Information</div>
        <div class="frow" style="margin-bottom:12px;">
          <div><div class="fs11 tc-2 fw6" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">Company Name</div><div class="fw6">Kimia Farma Trading</div></div>
          <div><div class="fs11 tc-2 fw6" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">Contact</div><div class="fw6">+62 827 2382 2345</div></div>
        </div>
        <div><div class="fs11 tc-2 fw6" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">Address</div><div style="font-size:13px;">Jl. Budi Utomo No. 1, Jakarta 10710</div></div>
      </div>
      <div class="card">
        <div class="ch"><span class="ctitle">Itemized Medicine List</span></div>
        <div class="tbl-wrap">
          <table style="table-layout:fixed;">
            <colgroup><col style="width:28%"><col style="width:15%"><col style="width:22%"><col style="width:8%"><col style="width:14%"><col style="width:13%"></colgroup>
            <thead><tr><th>Medicine Name</th><th>Category</th><th>Batch / Expiry</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
            <tbody>
              <tr><td><div class="fw6" style="font-size:13px;">Amoxicillin 500mg</div></td><td style="font-size:12px;">Antibiotic</td><td style="font-size:12px;">#KF07-3AM<br><span class="tc-2">EXP: 08/12/2025</span></td><td>200</td><td>Rp 12.500</td><td>Rp 2.500.000</td></tr>
              <tr><td><div class="fw6" style="font-size:13px;">Atorvastatin 20mg</div></td><td style="font-size:12px;">Statin</td><td style="font-size:12px;">#KF07-4AM<br><span class="tc-2">EXP: 08/30/2026</span></td><td>300</td><td>Rp 4.200</td><td>Rp 1.260.000</td></tr>
              <tr><td><div class="fw6" style="font-size:13px;">Lisinopril 10mg</div></td><td style="font-size:12px;">ACE Inhibitor</td><td style="font-size:12px;">#KF07-5AM<br><span class="tc-2">EXP: 08/09/2026</span></td><td>500</td><td>Rp 5.150</td><td>Rp 2.575.000</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div>
      <div class="card-p" style="margin-bottom:14px;">
        <div class="sec-title first">Order Details</div>
        <div class="irow"><span class="ilabel">Procured Date</span><span class="ival">Oct 24, 2023</span></div>
        <div class="irow"><span class="ilabel">Received Date</span><span class="ival">Oct 25, 2023</span></div>
        <div class="irow"><span class="ilabel">Receiver</span><span class="ival" style="font-size:12px;">apt. Hartono S.Farm</span></div>
        <div class="irow"><span class="ilabel">Status</span><span class="badge b-green">RECEIVED</span></div>
        <div style="margin-top:14px;padding:11px;background:#F0FDF4;border-radius:8px;border:1px solid #BBF7D0;">
          <div class="fs11 fw6" style="color:#065F46;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;">Payment Method</div>
          <div style="font-size:13px;color:#047857;font-weight:600;">M-Banking</div>
          <div class="fs11 tc-2">Ref: MB-88294401X</div>
        </div>
      </div>
      <div class="card-p">
        <div class="sec-title first">Financial Breakdown</div>
        <div class="fin-row"><span class="tc-2">Subtotal</span><span class="fw6">Rp 6.145.000</span></div>
        <div class="fin-row"><span class="tc-2">Tax (5%)</span><span class="fw6">Rp 307.250</span></div>
        <div class="fin-row fin-total"><span>Total Amount Paid</span><span class="tc-g">Rp 6.452.250</span></div>
        <button class="btn btn-p" style="width:100%;margin-top:18px;" onclick="showM('procM')">Confirm Receipt</button>
        <button class="btn btn-o btn-sm" style="width:100%;margin-top:8px;">Download Invoice</button>
      </div>
    </div>
  </div>
</div>

<!-- EDUCATION -->
<div id="p-education" class="page">
  <div class="pheader"><div><div class="ptitle">Manage Education</div><div class="psub">Customer education articles</div></div><button class="btn btn-p" onclick="go('edu-create',5)">+ Add Article</button></div>
  <div class="art-grid" id="artGrid"></div>
</div>

<!-- EDUCATION DETAIL -->
<div id="p-edu-detail" class="page">
  <div class="bc"><span onclick="go('education',5)">Education</span> › Article Detail</div>
  <div class="card-p" id="eduDetailContent"></div>
</div>

<!-- EDUCATION CREATE -->
<div id="p-edu-create" class="page">
  <div class="bc"><span onclick="go('education',5)">Education</span> › Add New Article</div>
  <div style="display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:18px;">
    <div class="form-page">
      <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Add new article</div>
      <div style="font-size:13px;color:var(--text2);margin-bottom:20px;">Create informative health education content for patients and staff.</div>
      <div class="fg"><label>Article Title</label><input type="text" id="eduTitle" placeholder="Example: Prevention of Seasonal Flu"></div>
      <div class="frow"><div class="fg"><label>Category</label><select id="eduCat"><option value="">Choose category</option><option>Penyakit Umum</option><option>Virus &amp; Infeksi</option><option>Penyakit Kronis</option><option>Penyakit Sendi</option><option>Onkologi</option></select></div><div class="fg"><label>Article Icon (emoji)</label><input type="text" id="eduIcon" placeholder="🏥" style="font-size:20px;text-align:center;"></div></div>
      <div class="fg"><label>Article Content</label><textarea id="eduContent" rows="9" placeholder="Write your article content here..."></textarea></div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
        <button class="btn btn-o" onclick="go('education',5)">Batal</button>
        <button class="btn btn-o" onclick="toast('👁 Mode pratinjau aktif!')">Pratinjau</button>
        <button class="btn btn-p" onclick="saveArticle()">Simpan Artikel</button>
      </div>
    </div>
    <div>
      <div class="card-p">
        <div class="fs11 fw6 tc-2" style="text-transform:uppercase;letter-spacing:.4px;margin-bottom:14px;">Info</div>
        <div style="font-size:13px;color:var(--text2);line-height:1.7;margin-bottom:10px;">📊 Artikel akan terlihat oleh <strong style="color:var(--text);">2.400+</strong> pasien terdaftar.</div>
        <div style="font-size:13px;color:var(--text2);line-height:1.7;margin-bottom:10px;">☁️ Draft tersimpan otomatis setiap 30 detik ke Cloud.</div>
        <div style="font-size:13px;color:var(--text2);line-height:1.7;">🔍 SEO Ready — Teroptimasi untuk pencarian internal Medisync.</div>
        <div id="autosaveTxt" style="display:none;margin-top:14px;font-size:12px;font-weight:600;color:var(--green);">✓ Draft saved automatically.</div>
      </div>
    </div>
  </div>
</div>

</div><!-- end main -->
</div><!-- end app -->

<!-- MODALS -->
<div class="moverlay" id="refillM">
  <div class="modal">
    <div class="mtitle">Order Refill</div>
    <div class="fg"><label>Supplier</label><select><option>Kimia Farma Trading</option><option>Kalbe Farma</option><option>Pharos Indonesia</option></select></div>
    <div class="fg"><label>Quantity</label><input type="number" placeholder="0" min="1"></div>
    <div class="frow"><div class="fg"><label>Purchase Price</label><input type="number" placeholder="Rp 0"></div><div class="fg"><label>Delivery Date</label><input type="date"></div></div>
    <div class="mactions"><button class="btn btn-o" onclick="closeM('refillM')">Cancel</button><button class="btn btn-p" onclick="closeM('refillM');toast('✅ Refill order submitted!')">Submit Order</button></div>
  </div>
</div>

<div class="moverlay" id="approveM">
  <div class="modal modal-sm">
    <div style="text-align:center;padding:6px 0;">
      <div class="conf-icon" style="background:var(--green-light);">✅</div>
      <div style="font-size:16px;font-weight:700;margin-bottom:8px;">Approve Prescription?</div>
      <div style="font-size:13px;color:var(--text2);margin-bottom:22px;">Are you sure you want to approve this prescription? This action cannot be undone.</div>
      <div style="display:flex;gap:10px;justify-content:center;"><button class="btn btn-o" onclick="closeM('approveM')">Cancel</button><button class="btn btn-p" onclick="confirmApprove()">Yes, Approve</button></div>
    </div>
  </div>
</div>

<div class="moverlay" id="rejectM">
  <div class="modal" style="width:400px;">
    <div class="mtitle">Reject with Notes</div>
    <div class="fg"><label>Reason for Rejection</label><textarea rows="4" placeholder="Enter reason for rejection..."></textarea></div>
    <div class="mactions"><button class="btn btn-o" onclick="closeM('rejectM')">Cancel</button><button class="btn btn-d" onclick="confirmReject()">Submit Rejection</button></div>
  </div>
</div>

<div class="moverlay" id="procM">
  <div class="modal modal-sm">
    <div style="text-align:center;padding:6px 0;">
      <div class="conf-icon" style="background:var(--green-light);">📦</div>
      <div style="font-size:16px;font-weight:700;margin-bottom:8px;">Confirm Receipt?</div>
      <div style="font-size:13px;color:var(--text2);margin-bottom:22px;">Confirm receipt of 3 items from Kimia Farma Trading? Stock will be updated immediately.</div>
      <div style="display:flex;gap:10px;justify-content:center;"><button class="btn btn-o" onclick="closeM('procM')">Cancel</button><button class="btn btn-p" onclick="closeM('procM');toast('✅ Receipt confirmed! Stock updated.')">Confirm Receipt</button></div>
    </div>
  </div>
</div>

<div id="toast"></div>

<script>
// ===========================
// API HELPER
// ===========================
const API = '/api';
const PER = 5;
let invPage=1, txnPage=1, rxPage=1;

function getAdminToken() { return localStorage.getItem('admin_token'); }
function setAdminToken(t) { localStorage.setItem('admin_token', t); }
function clearAdminToken() { localStorage.removeItem('admin_token'); localStorage.removeItem('admin_data'); }

async function api(path, options = {}) {
  const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
  const token = getAdminToken();
  if (token) headers['Authorization'] = 'Bearer ' + token;
  if (!(options.body instanceof FormData) && options.body) {
    headers['Content-Type'] = 'application/json';
  }
  const res = await fetch(API + path, Object.assign({}, options, { headers }));
  let data = null;
  try { data = await res.json(); } catch (e) { /* no body */ }
  if (!res.ok) {
    const msg = data && (data.message || Object.values(data.errors || {})[0]?.[0]) || 'Terjadi kesalahan';
    throw new Error(msg);
  }
  return data;
}
// Submit multipart form data with method spoofing (Laravel needs POST for file uploads,
// _method override lets it route to the real PUT endpoint).
async function apiForm(path, method, formData) {
  formData.append('_method', method);
  return api(path, { method: 'POST', body: formData });
}

// ===========================
// STATE
// ===========================
let MEDS = [];       // dari /api/obat
let KATEGORIS = [];  // dari /api/kategori
let TXNS = [];        // dari /api/admin/transaksi
let RXS = [];         // dari /api/admin/resep
let ARTICLES = [];    // dari /api/edukasi
let invData = [];
let currentEditId = null;
let currentRxId = null;
let currentTxnId = null;

// ---- NAVIGATION ----
function go(page, navIdx){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  const el=document.getElementById('p-'+page);
  if(el) el.classList.add('active');
  if(navIdx!==null && navIdx!==undefined){
    document.querySelectorAll('.ni').forEach((n,i)=>n.classList.toggle('active',i===navIdx));
  }
  window.scrollTo(0,0);
}

// ---- ADMIN AUTH ----
async function doAdminLogin(){
  const id = document.getElementById('admLoginId').value.trim();
  const pass = document.getElementById('admLoginPass').value;
  const errEl = document.getElementById('admLoginErr');
  errEl.style.display = 'none';
  if (!id || !pass) { errEl.textContent = 'ID Admin dan password wajib diisi.'; errEl.style.display='block'; return; }
  try {
    const data = await api('/admin/login', { method: 'POST', body: JSON.stringify({ id_admin: id, password: pass }) });
    setAdminToken(data.token);
    localStorage.setItem('admin_data', JSON.stringify(data.admin));
    showApp(data.admin);
  } catch (e) {
    errEl.textContent = e.message || 'Login gagal';
    errEl.style.display = 'block';
  }
}
async function doAdminLogout(){
  try { await api('/admin/logout', { method: 'POST' }); } catch(e) { /* ignore */ }
  clearAdminToken();
  document.getElementById('app').style.display='none';
  document.getElementById('loginPage').style.display='flex';
}

// ---- APP INIT ----
async function showApp(admin){
  document.getElementById('loginPage').style.display='none';
  document.getElementById('app').style.display='block';
  if (admin) {
    document.getElementById('adminNameDisplay').textContent = admin.nama_admin || admin.id_admin;
    document.getElementById('adminAvatar').textContent = (admin.nama_admin||admin.id_admin||'A').slice(0,2).toUpperCase();
  }
  await loadKategoris();
  await Promise.all([loadInventory(), loadTransaksi(), loadResep(), loadArticles(), loadStatistik()]);
  initCharts();
  startAutosave();
}

// Auto-login kalau token admin masih tersimpan di browser
window.addEventListener('load', () => {
  const token = getAdminToken();
  const cached = localStorage.getItem('admin_data');
  if (token && cached) {
    showApp(JSON.parse(cached));
  }
});

// ---- KATEGORI (untuk form obat) ----
async function loadKategoris(){
  try {
    KATEGORIS = await api('/kategori');
    const opts = KATEGORIS.map(k => `<option value="${k.id_kategori}">${k.nama_kategori}</option>`).join('');
    const cSel = document.getElementById('c-id_kategori');
    const eSel = document.getElementById('e-id_kategori');
    if (cSel) cSel.innerHTML = '<option value="">Select category</option>' + opts;
    if (eSel) eSel.innerHTML = opts;
  } catch (e) { toast('Gagal memuat kategori: ' + e.message); }
}

// ---- STATISTIK / DASHBOARD ----
async function loadStatistik(){
  try {
    const s = await api('/admin/statistik');
    const setEl = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    setEl('kpi-sales', 'Rp ' + Number(s.total_pendapatan).toLocaleString('id-ID'));
    setEl('kpi-totalobat', s.total_obat);
    setEl('kpi-lowstock', s.stok_menipis);
    setEl('kpi-customers', s.total_customer);
    window.__statistik = s;
  } catch (e) { /* silent - mungkin belum login sebagai admin */ }
}

// ---- INVENTORY ----
async function loadInventory(){
  try {
    const data = await api('/obat?per_page=200');
    MEDS = data.data || [];
    invData = [...MEDS];
    renderInv();
  } catch (e) { toast('Gagal memuat inventory: ' + e.message); }
}
function filterInv(q){
  invData = MEDS.filter(m =>
    m.nama_obat.toLowerCase().includes(q.toLowerCase()) ||
    (m.batch ?? '').toLowerCase().includes(q.toLowerCase())
  );
  invPage = 1;
  renderInv();
}
function filterInvStatus(s){
  const map = { 'Available':'aman', 'Expired Soon':'menipis', 'Out of Stock':'habis' };
  invData = s ? MEDS.filter(m => m.stok_status === map[s]) : [...MEDS];
  invPage=1; renderInv();
}
function renderInv(){
  const start=(invPage-1)*PER;
  const rows=invData.slice(start,start+PER);
  document.getElementById('invTbody').innerHTML = rows.map(m => `
<tr>
    <td><div class="fw6" style="font-size:13px;">${m.nama_obat}</div></td>
    <td>${m.kategori ? m.kategori.nama_kategori : '-'}</td>
    <td style="font-size:12px;">${m.batch ?? '-'}</td>
    <td style="font-weight:700;${m.stok<=m.stok_minimum?'color:#DC2626;':''}">${m.stok} units</td>
    <td>${invStatusBadge(m)}</td>
    <td style="font-size:12px;">${m.tanggal_expired ?? '-'}</td>
</tr>
<tr>
    <td colspan="6" style="padding:0 12px 10px;border-top:none;">
      <button class="btn btn-o btn-sm" onclick="openEditObat('${m.id_obat}')">✏️ Edit</button>
      <button class="btn btn-d btn-sm" onclick="hapusObat('${m.id_obat}')">🗑️ Delete</button>
    </td>
</tr>
`).join('');
  renderPagi('invPagi',invPage,Math.ceil(invData.length/PER),p=>{invPage=p;renderInv();});
}
function invStatusBadge(m){
  if (m.stok_status === 'habis') return '<span class="badge b-gray">OUT OF STOCK</span>';
  if (m.stok_status === 'menipis') return '<span class="badge b-yellow">LOW STOCK</span>';
  return '<span class="badge b-green">AVAILABLE</span>';
}

async function submitCreateObat(event){
  event.preventDefault();
  const fd = new FormData();
  fd.append('nama_obat', document.getElementById('c-nama_obat').value);
  fd.append('id_kategori', document.getElementById('c-id_kategori').value);
  fd.append('batch', document.getElementById('c-batch').value);
  fd.append('stok', document.getElementById('c-stok').value || 0);
  fd.append('stok_minimum', document.getElementById('c-stok_minimum').value || 0);
  fd.append('harga', document.getElementById('c-harga').value || 0);
  fd.append('perlu_resep', document.getElementById('c-perlu_resep').value);
  fd.append('peringatan', document.getElementById('c-peringatan').value);
  fd.append('tanggal_expired', document.getElementById('c-tanggal_expired').value);
  fd.append('deskripsi', document.getElementById('c-deskripsi').value);
  const foto = document.getElementById('c-foto_obat').files[0];
  if (foto) fd.append('foto_obat', foto);
  try {
    await api('/admin/obat', { method: 'POST', body: fd });
    toast('✅ New medicine added to inventory!');
    document.getElementById('inv-create-form').reset();
    await loadInventory();
    go('inventory',1);
  } catch (e) {
    toast('⚠ ' + e.message);
  }
  return false;
}

function openEditObat(id){
  const m = MEDS.find(x => x.id_obat === id);
  if (!m) return;
  currentEditId = id;
  document.getElementById('e-nama_obat').value = m.nama_obat || '';
  document.getElementById('e-id_kategori').value = m.id_kategori || '';
  document.getElementById('e-batch').value = m.batch || '';
  document.getElementById('e-stok').value = m.stok ?? 0;
  document.getElementById('e-stok_minimum').value = m.stok_minimum ?? 0;
  document.getElementById('e-harga').value = m.harga ?? 0;
  document.getElementById('e-perlu_resep').value = m.perlu_resep || 'tidak';
  document.getElementById('e-peringatan').value = m.peringatan || 'aman';
  document.getElementById('e-tanggal_expired').value = m.tanggal_expired || '';
  document.getElementById('e-deskripsi').value = m.deskripsi || '';
  document.getElementById('editBcName').textContent = m.nama_obat;
  go('inv-edit',1);
}
async function submitEditObat(event){
  event.preventDefault();
  if (!currentEditId) { toast('⚠ Tidak ada obat yang dipilih'); return false; }
  const fd = new FormData();
  fd.append('nama_obat', document.getElementById('e-nama_obat').value);
  fd.append('id_kategori', document.getElementById('e-id_kategori').value);
  fd.append('batch', document.getElementById('e-batch').value);
  fd.append('stok', document.getElementById('e-stok').value || 0);
  fd.append('stok_minimum', document.getElementById('e-stok_minimum').value || 0);
  fd.append('harga', document.getElementById('e-harga').value || 0);
  fd.append('perlu_resep', document.getElementById('e-perlu_resep').value);
  fd.append('peringatan', document.getElementById('e-peringatan').value);
  fd.append('tanggal_expired', document.getElementById('e-tanggal_expired').value);
  fd.append('deskripsi', document.getElementById('e-deskripsi').value);
  const foto = document.getElementById('e-foto_obat').files[0];
  if (foto) fd.append('foto_obat', foto);
  try {
    await apiForm('/admin/obat/' + currentEditId, 'PUT', fd);
    toast('✅ Medicine details updated!');
    await loadInventory();
    go('inventory',1);
  } catch (e) {
    toast('⚠ ' + e.message);
  }
  return false;
}
async function hapusObat(id){
  if (!confirm('Yakin mau hapus obat ini?')) return;
  try {
    await api('/admin/obat/' + id, { method: 'DELETE' });
    toast('✅ Obat dihapus');
    await loadInventory();
  } catch (e) {
    toast('⚠ ' + e.message);
  }
}

// ---- TRANSACTIONS ----
async function loadTransaksi(){
  try {
    const data = await api('/admin/transaksi');
    TXNS = data.data || [];
    renderTxn();
  } catch (e) { /* silent, mungkin belum ada transaksi */ }
}
function renderTxn(){
  const start=(txnPage-1)*PER;
  const rows=TXNS.slice(start,start+PER);
  document.getElementById('txnTbody').innerHTML=rows.map(t=>{
    const med = (t.details||[]).map(d => (d.obat?d.obat.nama_obat:d.id_obat) + ' ×' + d.qty).join(', ');
    const patient = t.customer ? t.customer.nama_customer : t.email_customer;
    const date = t.tanggal_transaksi ? new Date(t.tanggal_transaksi).toLocaleString('id-ID') : '-';
    return `
    <tr>
      <td style="color:var(--green);font-weight:600;font-size:12px;">${t.kode_transaksi || t.id_transaksi}</td>
      <td class="fw6" style="font-size:12px;">${patient}</td>
      <td style="font-size:12px;">${med}</td>
      <td style="font-size:12px;">${date}</td>
      <td style="font-size:12px;">${t.metode_pembayaran}</td>
      <td style="font-weight:600;font-size:12px;">Rp ${Number(t.total).toLocaleString('id-ID')}</td>
      <td style="font-size:12px;">${t.status_pembayaran}</td>
      <td>${txnStatusControls(t)}</td>
    </tr>`;
  }).join('');
  renderPagi('txnPagi',txnPage,Math.ceil(TXNS.length/PER),p=>{txnPage=p;renderTxn();});
}
function txnStatusBadge(s){
  const map = {
    'menunggu pembayaran': 'badge b-yellow', 'di proses':'badge b-blue',
    'di kirim':'badge b-blue', 'selesai':'badge b-green',
  };
  return `<span class="${map[s]||'badge b-gray'}">${s}</span>`;
}
function txnStatusControls(t){
  const order = ['menunggu pembayaran','di proses','di kirim','selesai'];
  const idx = order.indexOf(t.status_pesanan);
  const next = order[idx+1];
  return `${txnStatusBadge(t.status_pesanan)}${next ? ` <button class="btn btn-o btn-sm" style="margin-left:4px;padding:3px 8px;font-size:10.5px;" onclick="advanceTxn('${t.id_transaksi}','${next}')">→ ${next}</button>` : ''}`;
}
async function advanceTxn(id, nextStatus){
  try {
    await api('/admin/transaksi/' + id, { method: 'PUT', body: JSON.stringify({ status_pesanan: nextStatus }) });
    toast('✅ Status transaksi diperbarui');
    await loadTransaksi();
  } catch (e) { toast('⚠ ' + e.message); }
}

// ---- PRESCRIPTIONS ----
async function loadResep(){
  try {
    const data = await api('/admin/resep');
    RXS = data.data || [];
    renderRx();
  } catch (e) { /* silent */ }
}
function renderRx(){
  const start=(rxPage-1)*PER;
  const rows=RXS.slice(start,start+PER);
  document.getElementById('rxTbody').innerHTML=rows.map(r=>{
    const patient = r.customer ? r.customer.nama_customer : r.email_customer;
    const initials = (patient||'?').slice(0,2).toUpperCase();
    const date = r.tanggal_upload ? new Date(r.tanggal_upload).toLocaleDateString('id-ID') : '-';
    return `
    <tr>
      <td style="color:var(--green);font-weight:600;font-size:12px;">${r.id_resep}</td>
      <td><div style="display:flex;align-items:center;gap:7px;"><div style="width:26px;height:26px;border-radius:50%;background:var(--green-light);color:var(--green);display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;flex-shrink:0;">${initials}</div><span class="fw6" style="font-size:12px;">${patient}</span></div></td>
      <td style="font-size:12px;">${r.nama_dokter || '-'}</td>
      <td style="font-size:12px;">${r.catatan || '-'}</td>
      <td>${rxBadge(r.status_verifikasi)}</td>
      <td style="font-size:12px;">
        ${date}
        ${r.status_verifikasi==='pending' ? `<div style="margin-top:4px;"><button class="btn btn-p btn-sm" style="padding:3px 8px;font-size:10.5px;" onclick="openVerifikasi('${r.id_resep}','diterima')">Approve</button> <button class="btn btn-d btn-sm" style="padding:3px 8px;font-size:10.5px;" onclick="openVerifikasi('${r.id_resep}','ditolak')">Reject</button></div>` : ''}
      </td>
    </tr>`;
  }).join('');
  renderPagi('rxPagi',rxPage,Math.ceil(RXS.length/PER),p=>{rxPage=p;renderRx();});
}
function rxBadge(s){
  if(s==='diterima') return '<span class="badge b-green">Approved</span>';
  if(s==='pending') return '<span class="badge b-yellow">Pending</span>';
  return '<span class="badge b-red">Rejected</span>';
}
function openVerifikasi(id, status){
  currentRxId = id;
  if (status === 'diterima') showM('approveM'); else showM('rejectM');
}
async function confirmApprove(){
  await doVerifikasi('diterima', '');
  closeM('approveM');
}
async function confirmReject(){
  const notes = document.querySelector('#rejectM textarea')?.value || '';
  await doVerifikasi('ditolak', notes);
  closeM('rejectM');
}
async function doVerifikasi(status, catatan){
  if (!currentRxId) return;
  try {
    await api('/admin/resep/' + currentRxId + '/verifikasi', {
      method: 'POST', body: JSON.stringify({ status, catatan }),
    });
    toast(status==='diterima' ? '✅ Prescription approved!' : '❌ Prescription rejected.');
    await loadResep();
  } catch (e) { toast('⚠ ' + e.message); }
}

// ---- EDUCATION ----
async function loadArticles(){
  try {
    const data = await api('/edukasi');
    ARTICLES = data.data || [];
    renderArticles();
  } catch (e) { /* silent */ }
}
function renderArticles(){
  document.getElementById('artGrid').innerHTML=ARTICLES.map(a=>`
    <div class="art-card" onclick="openArt('${a.id_edukasi}')">
      <div class="art-icon">${a.icon || '📄'}</div>
      <div class="art-title">${a.judul}</div>
      <div class="art-prev">${(a.konten||'').substring(0,110)}...</div>
    </div>`).join('');
}
function openArt(id){
  const a=ARTICLES.find(x=>x.id_edukasi===id);
  if (!a) return;
  document.getElementById('eduDetailContent').innerHTML=`
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
      <div style="font-size:44px;">${a.icon || '📄'}</div>
      <div><div style="font-size:20px;font-weight:700;">${a.judul}</div><span class="badge b-green">${a.kategori || 'Umum'}</span></div>
    </div>
    <div style="font-size:14px;line-height:1.8;">${a.konten}</div>
    <div style="margin-top:22px;display:flex;gap:10px;">
      <button class="btn btn-o" onclick="go('education',5)">← Back</button>
      <button class="btn btn-d" onclick="hapusArtikel('${a.id_edukasi}')">Delete Article</button>
    </div>`;
  go('edu-detail',5);
}
async function hapusArtikel(id){
  if (!confirm('Hapus artikel ini?')) return;
  try {
    await api('/admin/edukasi/' + id, { method: 'DELETE' });
    toast('✅ Artikel dihapus');
    await loadArticles();
    go('education',5);
  } catch (e) { toast('⚠ ' + e.message); }
}
async function saveArticle(){
  const t=document.getElementById('eduTitle').value.trim();
  if(!t){toast('⚠ Judul artikel wajib diisi!');return;}
  const c=document.getElementById('eduContent').value;
  const i=document.getElementById('eduIcon').value||'📄';
  const cat=document.getElementById('eduCat').value||'Umum';
  try {
    await api('/admin/edukasi', {
      method: 'POST',
      body: JSON.stringify({ judul: t, konten: c, icon: i, kategori: cat }),
    });
    await loadArticles();
    toast('✅ Artikel berhasil disimpan!');
    document.getElementById('eduTitle').value = '';
    document.getElementById('eduContent').value = '';
    go('education',5);
  } catch (e) {
    toast('⚠ ' + e.message);
  }
}
function startAutosave(){
  setInterval(()=>{
    const el=document.getElementById('autosaveTxt');
    if(el){el.style.display='block';setTimeout(()=>el.style.display='none',2500);}
  },30000);
}

// ---- PAGINATION ----
function renderPagi(id,cur,total,cb){
  const el=document.getElementById(id);
  if(!el) return;
  if(total<=1){el.innerHTML='';return;}
  let h=`<button class="pbtn" ${cur===1?'disabled':''} onclick="(${cb.toString()})(${cur-1})">‹ Prev</button>`;
  for(let i=1;i<=total;i++){
    if(total>6 && i>2 && i<total-1 && Math.abs(i-cur)>1){
      if(i===3) h+='<span style="padding:0 4px;color:var(--text2);font-size:12px;">...</span>';
      continue;
    }
    h+=`<button class="pbtn ${i===cur?'active':''}" onclick="(${cb.toString()})(${i})">${i}</button>`;
  }
  h+=`<button class="pbtn" ${cur===total?'disabled':''} onclick="(${cb.toString()})(${cur+1})">Next ›</button>`;
  el.innerHTML=h;
}

// ---- MODALS ----
function showM(id){document.getElementById(id).classList.add('show');}
function closeM(id){document.getElementById(id).classList.remove('show');}
document.addEventListener('click',e=>{if(e.target.classList.contains('moverlay'))e.target.classList.remove('show');});

// ---- TOAST ----
function toast(msg){
  const el=document.getElementById('toast');
  el.textContent=msg;
  el.style.display='flex';
  clearTimeout(el._t);
  el._t=setTimeout(()=>el.style.display='none',3000);
}

// ---- CHARTS ----
let topSellChartInst = null;
function renderTopSellChart(){
  const metric = document.getElementById('topSellMetric')?.value || 'qty';
  const top = (window.__statistik?.top_obat_terlaris || []);
  const labels = top.map(t => t.obat ? t.obat.nama_obat : t.id_obat);
  const values = top.map(t => metric === 'revenue' ? (t.total_terjual * (t.obat?.harga||0)) : t.total_terjual);
  const colors = ['#2E7D32','#4CAF50','#81C784','#A5D6A7','#C8E6C9'];
  const cv = document.getElementById('topSellChart');
  if(!cv) return;
  if(topSellChartInst){topSellChartInst.destroy();topSellChartInst=null;}
  topSellChartInst = new Chart(cv,{
    type:'bar',
    data:{labels,datasets:[{data:values,backgroundColor:colors,borderRadius:6,borderSkipped:false}]},
    options:{
      responsive:true,maintainAspectRatio:false,
      plugins:{legend:{display:false},tooltip:{callbacks:{label:ctx=>{
        return metric==='revenue'?' Rp '+Number(ctx.parsed.y).toLocaleString('id-ID'):' '+ctx.parsed.y+' unit';
      }}}},
      scales:{
        x:{grid:{display:false},ticks:{font:{size:11}}},
        y:{grid:{color:'#F3F4F6'},ticks:{font:{size:11}}}
      }
    }
  });
}

function initCharts(){
  renderTopSellChart();
  setTimeout(()=>{
    const rv=document.getElementById('revChart');
    const weekly = window.__statistik?.transaksi_mingguan || [];
    const labels = weekly.length ? weekly.map(w => w.tanggal) : ['-'];
    const values = weekly.length ? weekly.map(w => w.total) : [0];
    if(rv) new Chart(rv,{type:'bar',data:{labels,datasets:[{label:'Revenue',data:values,backgroundColor:'#A5D6A7',borderRadius:6,borderSkipped:false}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{font:{size:11}}},y:{grid:{color:'#F3F4F6'},ticks:{callback:v=>'Rp '+(v/1000).toFixed(0)+'rb',font:{size:11}}}}}});
    const py=document.getElementById('payChart');
    if(py) new Chart(py,{type:'doughnut',data:{labels:['M-Banking','E-Wallet'],datasets:[{data:[65,35],backgroundColor:['#2E7D32','#A5D6A7'],borderWidth:3,borderColor:'#fff'}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},cutout:'62%'}});
  },200);
}
</script>
</body>
</html>
