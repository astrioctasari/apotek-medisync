<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medisync — Apotek Digital</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --navy:#1565C0;--navy2:#1976D2;--mint:#19C5A7;--mint2:#15b097;
  --bg:#EEF4FF;--white:#fff;--border:#C8DAFB;
  --text:#1a3a6e;--muted:#6B87B0;--dark:#1565C0;
  --red:#EF4444;--green:#10B981;--yellow:#F59E0B;
  --shadow:0 2px 8px rgba(21,101,192,0.10);--r:12px;--rb:8px;
}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
h1,h2,h3,h4{font-family:'Poppins',sans-serif}
button{cursor:pointer;font-family:'Inter',sans-serif}
a{text-decoration:none;cursor:pointer}

/* ===================== HOMEPAGE (LANDING) ===================== */
#landing{background:var(--bg);min-height:100vh;display:flex;flex-direction:column}

/* HOME NAVBAR — putih & biru */
.home-nav{
  background:#fff;color:var(--navy);height:64px;
  display:flex;align-items:center;padding:0 32px;gap:16px;
  position:sticky;top:0;z-index:200;flex-shrink:0;
  border-bottom:1.5px solid #e8edf5;
  box-shadow:0 2px 12px rgba(21,101,192,.07);
}
.hn-logo{font-family:'Poppins',sans-serif;font-size:20px;font-weight:800;color:var(--navy);margin-right:12px;white-space:nowrap}
.hn-logo span{color:var(--mint)}
.hn-links{display:flex;align-items:center;gap:2px}
.hn-link{padding:8px 15px;border:none;background:none;color:#5a6e8c;font-size:13.5px;font-weight:500;border-radius:8px;transition:.2s}
.hn-link:hover{background:#f0f5ff;color:var(--navy)}
.hn-link.act{background:#e8f0fe;color:var(--navy2);font-weight:600}
.hn-search{position:relative;flex:1;max-width:360px}
.hn-search input{
  width:100%;padding:9px 12px 9px 36px;background:#f4f7fb;
  border:1.5px solid #dde4f0;border-radius:9px;color:var(--text);font-size:13px;outline:none;
  font-family:'Inter',sans-serif;transition:.2s;
}
.hn-search input::placeholder{color:#9aaec5}
.hn-search input:focus{background:#fff;border-color:var(--navy2);box-shadow:0 0 0 3px rgba(26,58,138,.08)}
.hn-search-ic{position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:14px;color:#9aaec5}
.hn-btns{display:flex;gap:8px;align-items:center;margin-left:auto}
.hn-btn-login{padding:8px 18px;background:none;border:1.5px solid #c5d3e8;border-radius:9px;font-size:13px;font-weight:600;color:var(--navy);transition:.15s;font-family:'Inter',sans-serif}
.hn-btn-login:hover{border-color:var(--navy);background:#f0f5ff}
.hn-btn-reg{padding:8px 18px;background:var(--navy);border:none;border-radius:9px;font-size:13px;font-weight:700;color:#fff;transition:.15s;font-family:'Poppins',sans-serif;box-shadow:0 2px 8px rgba(21,101,192,.25)}
.hn-btn-reg:hover{background:var(--navy2)}

/* HERO SECTION */
.home-hero{
  background:#fff;
  padding:52px 60px 0;
  display:flex;align-items:flex-end;gap:40px;
  min-height:320px;position:relative;overflow:hidden;
}
.hh-left{flex:1;padding-bottom:44px}
.hh-left h1{font-size:38px;font-weight:800;color:var(--navy);line-height:1.18;margin-bottom:14px}
.hh-left h1 span{color:var(--mint)}
.hh-left p{font-size:14px;color:var(--muted);line-height:1.7;max-width:420px;margin-bottom:24px}
.hh-search{display:flex;align-items:center;gap:0;background:#fff;border:1.5px solid var(--border);border-radius:10px;overflow:hidden;max-width:400px;box-shadow:0 2px 10px rgba(21,101,192,.06)}
.hh-search input{flex:1;padding:12px 16px;border:none;outline:none;font-size:13.5px;color:var(--text);font-family:'Inter',sans-serif;background:transparent}
.hh-search input::placeholder{color:var(--muted)}
.hh-search button{padding:10px 20px;background:var(--mint);border:none;color:#fff;font-size:13.5px;font-weight:600;font-family:'Poppins',sans-serif;cursor:pointer;transition:.15s;white-space:nowrap}
.hh-search button:hover{background:var(--mint2)}
.hh-right{width:320px;flex-shrink:0;align-self:flex-end;position:relative}
.hh-right img{width:100%;height:268px;object-fit:cover;object-position:top center;border-radius:16px 16px 0 0;display:block}
.hh-badge{
  position:absolute;bottom:18px;left:-18px;
  background:#fff;border-radius:12px;padding:10px 14px;display:flex;align-items:center;gap:9px;
  box-shadow:0 4px 16px rgba(21,101,192,.12);
}
.hh-badge-icon{width:34px;height:34px;background:linear-gradient(135deg,var(--mint),#0fa88d);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.hh-badge-text div:first-child{font-size:11px;color:var(--muted)}
.hh-badge-text div:last-child{font-size:13px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}

/* HOME CONTENT WRAPPER */
.home-body{max-width:1140px;margin:0 auto;padding:32px 60px;width:100%}

/* SECTION TITLES */
.hs-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.hs-title{font-size:18px;font-weight:700;color:var(--navy)}
.hs-all{font-size:13px;color:var(--mint);font-weight:600}

/* KATEGORI LAYANAN */
.cat-grid-home{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:36px}
.cat-card-home{background:#fff;border:1px solid var(--border);border-radius:12px;padding:16px;display:flex;flex-direction:column;align-items:center;text-align:center;gap:8px;cursor:pointer;transition:.2s}
.cat-card-home:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(21,101,192,.07);border-color:var(--mint)}
.cch-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px}
.cch-name{font-size:13.5px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}
.cch-desc{font-size:11.5px;color:var(--muted);line-height:1.5}

/* PENAWARAN SPESIAL */
.promo-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:36px}
.promo-card{border-radius:14px;overflow:hidden;position:relative;min-height:160px;display:flex;flex-direction:column;justify-content:flex-end;cursor:pointer}
.promo-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.promo-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(21,101,192,.85) 0%,rgba(21,101,192,.35) 55%,transparent 100%)}
.promo-body{position:relative;z-index:1;padding:18px 20px}
.promo-badge{display:inline-block;padding:3px 10px;background:var(--red);color:#fff;border-radius:6px;font-size:10px;font-weight:700;margin-bottom:7px;letter-spacing:.3px}
.promo-badge-mint{background:var(--mint)}
.promo-title{font-size:17px;font-weight:800;color:#fff;line-height:1.2;margin-bottom:5px;font-family:'Poppins',sans-serif}
.promo-sub{font-size:12px;color:rgba(255,255,255,.72);margin-bottom:12px;line-height:1.5}
.promo-btn{display:inline-block;padding:8px 16px;background:#fff;color:var(--navy);border:none;border-radius:8px;font-size:12.5px;font-weight:700;font-family:'Poppins',sans-serif;cursor:pointer;transition:.15s}
.promo-btn:hover{background:var(--bg)}
.promo-btn-mint{background:var(--mint);color:#fff}
.promo-btn-mint:hover{background:var(--mint2);color:#fff}

/* PRODUK POPULER */
.home-prod-slider{position:relative;margin-bottom:36px}
.hps-wrap{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.hps-nav{width:30px;height:30px;border-radius:50%;background:#fff;border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:14px;color:var(--navy);cursor:pointer;transition:.15s;box-shadow:0 2px 6px rgba(21,101,192,.06)}
.hps-nav:hover{background:var(--navy);color:#fff;border-color:var(--navy)}

/* NEWSLETTER */
.newsletter-sec{
  background:linear-gradient(130deg,#1565C0 0%,#1976D2 60%,#2196F3 100%);
  border-radius:16px;padding:36px 44px;display:flex;align-items:center;justify-content:space-between;gap:28px;margin-bottom:36px;
}
.nl-left h3{font-size:18px;font-weight:700;color:#fff;margin-bottom:5px;font-family:'Poppins',sans-serif}
.nl-left p{font-size:12.5px;color:rgba(255,255,255,.6);line-height:1.6;max-width:340px}
.nl-right{display:flex;gap:0;background:rgba(255,255,255,.1);border-radius:9px;overflow:hidden;min-width:300px;border:1px solid rgba(255,255,255,.15)}
.nl-right input{flex:1;padding:12px 14px;background:transparent;border:none;outline:none;color:#fff;font-size:13px;font-family:'Inter',sans-serif}
.nl-right input::placeholder{color:rgba(255,255,255,.4)}
.nl-right button{padding:12px 20px;background:var(--mint);border:none;color:#fff;font-size:13px;font-weight:600;font-family:'Poppins',sans-serif;cursor:pointer;white-space:nowrap;transition:.15s}
.nl-right button:hover{background:var(--mint2)}

/* HOME FOOTER */
.home-footer{background:#1565C0;color:rgba(255,255,255,.7);padding:40px 60px 24px}
.home-footer .hn-logo{color:#fff}
.home-footer .hn-logo span{color:#a8d8ff}
.hf-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:28px;margin-bottom:28px}
.hf-brand p{font-size:12px;line-height:1.7;color:rgba(255,255,255,.65);max-width:210px;margin-top:8px}
.hf-col h4{font-size:12.5px;font-weight:700;color:#fff;margin-bottom:12px;font-family:'Poppins',sans-serif}
.hf-col a{display:block;font-size:12px;color:rgba(255,255,255,.65);margin-bottom:7px;transition:.15s}
.hf-col a:hover{color:#fff}
.hf-bottom{border-top:1px solid rgba(255,255,255,.2);padding-top:18px;display:flex;align-items:center;justify-content:space-between;font-size:11.5px;color:rgba(255,255,255,.5)}
.hf-socials{display:flex;gap:7px}
.hf-social{width:30px;height:30px;border-radius:7px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:13px;transition:.15s;cursor:pointer;color:rgba(255,255,255,.75)}
.hf-social:hover{background:var(--mint);color:#fff}

/* ===================== MODALS ===================== */
.modal-ov{
  position:fixed;inset:0;background:rgba(21,101,192,.72);
  display:none;align-items:center;justify-content:center;z-index:1000;
  backdrop-filter:blur(5px);
}
.modal-ov.open{display:flex}
.mc{background:#fff;border-radius:20px;padding:36px;width:460px;max-height:90vh;overflow-y:auto;position:relative}
.mc h2{font-size:22px;font-weight:700;color:var(--navy);margin-bottom:4px}
.mc .mc-sub{color:var(--muted);font-size:13px;margin-bottom:22px}
.mc-close{position:absolute;right:18px;top:18px;background:none;border:none;font-size:20px;color:var(--muted);width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center}
.mc-close:hover{background:var(--bg)}
.fg{margin-bottom:15px}
.fg label{display:block;font-size:12.5px;font-weight:500;color:var(--text);margin-bottom:5px}
.fg input,.fg select,.fg textarea{
  width:100%;padding:11px 13px;border:1.5px solid var(--border);border-radius:var(--rb);
  font-size:13.5px;color:var(--text);background:#fff;outline:none;transition:.2s;
  font-family:'Inter',sans-serif;
}
.fg input:focus,.fg select:focus,.fg textarea:focus{border-color:var(--mint);box-shadow:0 0 0 3px rgba(25,197,167,.1)}
.iw{position:relative}
.iw input{padding-right:42px}
.eye{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);font-size:16px}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.divider{display:flex;align-items:center;gap:10px;margin:14px 0;color:var(--muted);font-size:12px}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--border)}
.btn-google{width:100%;padding:11px;background:#fff;border:1.5px solid var(--border);border-radius:var(--rb);font-size:13.5px;font-weight:500;display:flex;align-items:center;justify-content:center;gap:9px;transition:.2s}
.btn-google:hover{background:var(--bg)}
.g-icon{width:18px;height:18px}
.chk-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.chk-lbl{display:flex;align-items:center;gap:7px;font-size:12.5px;color:var(--muted)}
.forgot{font-size:12.5px;color:var(--mint);font-weight:500}
.mc-link{text-align:center;margin-top:14px;font-size:12.5px;color:var(--muted)}
.mc-link a{color:var(--mint);font-weight:500}

/* ===================== APP SHELL ===================== */
#app{display:none;min-height:100vh;flex-direction:column}
/* TOP NAV */
.topnav{
  background:#1565C0;color:#fff;height:56px;
  display:flex;align-items:center;padding:0 20px;gap:14px;
  position:sticky;top:0;z-index:200;flex-shrink:0;
}
.tn-logo{font-family:'Poppins',sans-serif;font-size:18px;font-weight:800;color:#fff;margin-right:8px;white-space:nowrap}
.tn-logo span{color:var(--mint)}
.tn-search{position:relative;flex:1;max-width:380px}
.tn-search input{
  width:100%;padding:8px 12px 8px 36px;background:rgba(255,255,255,.1);
  border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#fff;font-size:13px;outline:none;
}
.tn-search input::placeholder{color:rgba(255,255,255,.45)}
.tn-search input:focus{background:rgba(255,255,255,.15);border-color:var(--mint)}
.tn-search-ic{position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;color:rgba(255,255,255,.45)}
.tn-links{display:flex;align-items:center;gap:2px;margin-left:auto}
.tn-link{padding:7px 14px;border:none;background:none;color:rgba(255,255,255,.7);font-size:13.5px;font-weight:500;border-radius:7px;transition:.2s}
.tn-link:hover,.tn-link.act{background:rgba(255,255,255,.12);color:#fff}
.tn-link.act{color:var(--mint)}
.tn-icon{width:36px;height:36px;background:none;border:none;color:rgba(255,255,255,.75);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:17px;transition:.2s;position:relative}
.tn-icon:hover{background:rgba(255,255,255,.12);color:#fff}
.tn-badge{position:absolute;top:3px;right:3px;width:16px;height:16px;background:var(--red);color:#fff;font-size:9.5px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;border:2px solid #1565C0}
.tn-logout{padding:7px 16px;background:rgba(239,68,68,.15);color:#fc8181;border:1px solid rgba(239,68,68,.3);border-radius:8px;font-size:13px;font-weight:600;margin-left:6px}
.tn-logout:hover{background:rgba(239,68,68,.25)}

/* LAYOUT: sidebar + content */
.app-body{display:flex;flex:1;min-height:calc(100vh - 56px)}
.sidebar{
  width:220px;background:#fff;border-right:1px solid var(--border);
  padding:20px 0;display:flex;flex-direction:column;flex-shrink:0;
  position:sticky;top:56px;height:calc(100vh - 56px);overflow-y:auto;
}
.sb-section{margin-bottom:6px}
.sb-label{font-size:10.5px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.6px;padding:8px 20px 4px}
.sb-item{
  display:flex;align-items:center;gap:10px;padding:10px 20px;
  font-size:13.5px;color:var(--muted);transition:.15s;border:none;background:none;width:100%;text-align:left;
  border-left:3px solid transparent;
}
.sb-item:hover{background:#f7f8fa;color:var(--navy)}
.sb-item.act{background:rgba(25,197,167,.08);color:var(--mint);border-left-color:var(--mint);font-weight:600}
.sb-icon{font-size:16px;width:20px;text-align:center}
.sb-cnt{margin-left:auto;background:var(--mint);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px}
/* Category checkbox list */
.sb-cat-item{
  display:flex;align-items:center;gap:10px;padding:8px 4px;
  cursor:pointer;border-radius:6px;transition:.12s;
}
.sb-cat-item:hover{background:#f7f8fa}
.sb-cat-chk{
  width:17px;height:17px;border:1.5px solid var(--border);border-radius:4px;
  display:flex;align-items:center;justify-content:center;
  font-size:11px;font-weight:700;color:transparent;
  background:#fff;flex-shrink:0;transition:.12s;
}
.sb-cat-chk.act{background:var(--navy);border-color:var(--navy);color:#fff}
.sb-cat-lbl{font-size:13.5px;color:var(--text);font-family:'Inter',sans-serif}

/* MAIN CONTENT */
.main{flex:1;overflow-x:hidden;min-width:0}

/* FOOTER */
.app-footer{
  background:#1565C0;color:rgba(255,255,255,.7);
  padding:14px 28px;font-size:12px;display:flex;align-items:center;justify-content:space-between;
  flex-shrink:0;
}
.app-footer a{color:rgba(255,255,255,.55);margin-left:16px;font-size:11.5px}
.app-footer .fl{color:#fff;font-size:12.5px;font-weight:600;font-family:'Poppins',sans-serif}

/* ===================== PAGE WRAPPER ===================== */
.pg{display:none;padding:24px 28px;min-height:100%}
.pg.act{display:block}
.pg-head{display:flex;align-items:center;gap:12px;margin-bottom:20px}
.pg-title{font-size:22px;font-weight:700;color:var(--navy)}
.pg-back{width:34px;height:34px;border:1.5px solid var(--border);border-radius:8px;background:#fff;display:flex;align-items:center;justify-content:center;font-size:16px;transition:.15s}
.pg-back:hover{border-color:var(--navy);background:var(--bg)}

/* ===================== DASHBOARD ===================== */
/* Hero */
.dash-hero{
  background:linear-gradient(130deg,#1565C0 0%,#1976D2 60%,#2196F3 100%);
  border-radius:16px;padding:28px 32px;color:#fff;margin-bottom:22px;
  display:flex;align-items:center;justify-content:space-between;position:relative;overflow:hidden;
}
.dh-bg1{position:absolute;right:-40px;top:-40px;width:220px;height:220px;border-radius:50%;background:rgba(25,197,167,.1)}
.dh-bg2{position:absolute;right:100px;bottom:-60px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.04)}
.dh-left{position:relative;z-index:1}
.dh-greet{font-size:12.5px;color:rgba(255,255,255,.6);margin-bottom:3px}
.dh-name{font-size:26px;font-weight:700;margin-bottom:6px}
.dh-name span{color:var(--mint)}
.dh-sub{font-size:12.5px;color:rgba(255,255,255,.6);max-width:380px;line-height:1.6}
.dh-stats{display:flex;gap:12px;position:relative;z-index:1}
.dh-stat{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.12);border-radius:12px;padding:18px 22px;text-align:center;backdrop-filter:blur(8px)}
.dh-stat-n{font-size:26px;font-weight:700;color:var(--mint);font-family:'Poppins',sans-serif}
.dh-stat-l{font-size:11px;color:rgba(255,255,255,.6);margin-top:3px}

/* category tabs */
.cat-tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px}
.ct{padding:7px 18px;border-radius:20px;border:1.5px solid var(--border);font-size:12.5px;font-weight:500;background:#fff;color:var(--muted);transition:.15s}
.ct:hover,.ct.act{background:var(--navy);color:#fff;border-color:var(--navy)}

/* section row */
.sec-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.sec-title{font-size:18px;font-weight:700;color:var(--navy)}
.see-all{font-size:12.5px;color:var(--mint);font-weight:500}

/* PRODUCT GRID */
.prod-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:1100px){.prod-grid{grid-template-columns:repeat(2,1fr)}}

.prod-card{background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;transition:.2s}
.prod-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(21,101,192,.10)}
.pc-img{height:148px;background:linear-gradient(135deg,#eef2ff,#e0f7f4);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.pc-img-inner{font-size:58px;line-height:1}
.pc-body{padding:14px 16px}
.pc-name{font-size:14px;font-weight:600;color:var(--text);margin-bottom:3px;font-family:'Poppins',sans-serif}
.pc-desc{font-size:11.5px;color:var(--muted);line-height:1.5;margin-bottom:10px}
.pc-price{font-size:16px;font-weight:700;color:var(--navy);margin-bottom:10px;font-family:'Poppins',sans-serif}
.pc-badge{position:absolute;top:9px;left:9px;padding:3px 10px;border-radius:6px;font-size:10.5px;font-weight:700}
.pb-bebas{background:#DCFCE7;color:#166534}
.pb-keras{background:#FEE2E2;color:#991B1B}
.pb-vitamin{background:#DBEAFE;color:#1E40AF}
.pb-herbal{background:#FEF9C3;color:#92400E}
.pb-terbatas{background:#FEF3C7;color:#92400E}
.pc-btn{width:100%;padding:9px;border:none;border-radius:var(--rb);font-size:12.5px;font-weight:600;transition:.15s;font-family:'Poppins',sans-serif}
.pc-btn-add{background:var(--mint);color:#fff}
.pc-btn-add:hover{background:var(--mint2)}
.pc-btn-rx{background:#FEE2E2;color:#991B1B}
.pc-btn-rx:hover{background:#fecaca}

/* ===================== WARNING MODAL ===================== */
.warn-ic{width:60px;height:60px;background:#FEF3C7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:28px}
.warn-title{font-size:19px;font-weight:700;color:var(--navy);text-align:center;margin-bottom:8px}
.warn-msg{text-align:center;color:var(--muted);font-size:13.5px;line-height:1.6;margin-bottom:20px}
.btn-full{width:100%;padding:12px;border-radius:var(--rb);font-size:13.5px;font-weight:600;border:none;margin-bottom:9px;font-family:'Poppins',sans-serif;transition:.15s}
.bf-navy{background:var(--navy);color:#fff}
.bf-navy:hover{background:var(--navy2)}
.bf-mint{background:rgba(25,197,167,.12);color:var(--mint);border:1.5px solid var(--mint)}
.bf-mint:hover{background:var(--mint);color:#fff}
.bf-ghost{background:none;color:var(--muted);border:1.5px solid var(--border)}
.bf-ghost:hover{background:var(--bg)}
.bf-green{background:var(--mint);color:#fff}
.bf-green:hover{background:var(--mint2)}
.bf-wa{background:#25D366;color:#fff}
.bf-wa:hover{background:#1db954}

/* ===================== UPLOAD RESEP ===================== */
.up-layout{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.up-zone{
  border:2.5px dashed var(--border);border-radius:14px;
  padding:44px 24px;text-align:center;cursor:pointer;transition:.2s;background:#fff;
  display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:220px;
}
.up-zone:hover{border-color:var(--mint);background:rgba(25,197,167,.03)}
.up-zone-icon{font-size:44px;margin-bottom:12px;color:var(--muted)}
.up-zone h3{font-size:15px;font-weight:600;margin-bottom:5px}
.up-zone p{font-size:12.5px;color:var(--muted);line-height:1.5}
.ftype-row{display:flex;gap:6px;justify-content:center;margin-top:12px}
.ftype{padding:3px 11px;background:var(--navy);color:#fff;border-radius:6px;font-size:10.5px;font-weight:700}
.card-box{background:#fff;border-radius:14px;border:1px solid var(--border);padding:22px}
.card-box h3{font-size:16px;font-weight:700;color:var(--navy);margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid var(--border);font-family:'Poppins',sans-serif}
.status-row{display:flex;align-items:center;gap:8px;padding:11px;background:var(--bg);border-radius:10px;margin-bottom:8px}
.sp{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600}
.sp-ok{background:#DCFCE7;color:#166534}
.sp-wait{background:#FEF9C3;color:#92400E}
.sp-rej{background:#FEE2E2;color:#991B1B}
.apoteker-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:18px}
.ap-card{background:#fff;border-radius:12px;border:1px solid var(--border);padding:16px;text-align:center}
.ap-av{width:52px;height:52px;border-radius:50%;margin:0 auto 10px;display:flex;align-items:center;justify-content:center;font-size:22px;background:var(--bg)}
.ap-name{font-size:13px;font-weight:600;color:var(--text)}
.ap-role{font-size:11px;color:var(--muted);margin:2px 0 8px}
.ap-badge{display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:600;padding:3px 10px;border-radius:20px;background:#DCFCE7;color:#166534}

/* ===================== EDUKASI ===================== */
.edu-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px}
.edu-card{background:#fff;border-radius:14px;border:1px solid var(--border);padding:22px;transition:.2s;cursor:pointer}
.edu-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.edu-ic{width:50px;height:50px;border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;font-size:22px}
.edu-card h3{font-size:15px;font-weight:600;color:var(--navy);margin-bottom:6px;font-family:'Poppins',sans-serif}
.edu-card p{font-size:12.5px;color:var(--muted);line-height:1.6;margin-bottom:12px}
.edu-link{font-size:12.5px;color:var(--mint);font-weight:600}
.edu-hero{
  background:linear-gradient(130deg,#1565C0,#1976D2);
  border-radius:16px;padding:34px 40px;display:flex;align-items:center;justify-content:space-between;color:#fff;
}
.eh-left h2{font-size:22px;font-weight:700;margin-bottom:6px}
.eh-left p{font-size:13px;color:rgba(255,255,255,.7);margin-bottom:18px;max-width:400px;line-height:1.6}
.eh-doc{width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;font-size:64px;flex-shrink:0}

/* ===================== KONSULTASI ===================== */
.konsul-layout{display:grid;grid-template-columns:1fr 300px;gap:20px}
.tracker-card{background:#fff;border-radius:14px;border:1px solid var(--border);padding:24px;margin-bottom:18px}
.tracker-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
.tracker-title{font-size:15px;font-weight:700;color:var(--navy)}
.tracker-badge{padding:4px 12px;background:#DCFCE7;color:#166534;border-radius:20px;font-size:11.5px;font-weight:600}
.tracker-sub{font-size:12px;color:var(--muted);margin-bottom:16px}
.progress-bar{height:6px;background:var(--border);border-radius:3px;margin-bottom:20px;overflow:hidden}
.progress-fill{height:100%;background:var(--mint);border-radius:3px;width:40%}
.steps-row{display:flex;align-items:flex-start;gap:0}
.step{display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;position:relative}
.step:not(:last-child)::after{content:'';position:absolute;top:16px;left:55%;width:90%;height:2px;background:var(--border)}
.step.done:not(:last-child)::after{background:var(--mint)}
.step-circ{width:32px;height:32px;border-radius:50%;border:2px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;background:#fff;color:var(--muted);position:relative;z-index:1}
.step.done .step-circ{background:var(--mint);border-color:var(--mint);color:#fff}
.step.cur .step-circ{background:var(--navy);border-color:var(--navy);color:#fff}
.step-lbl{font-size:10.5px;color:var(--muted);text-align:center;font-weight:500}
.step.done .step-lbl,.step.cur .step-lbl{color:var(--navy);font-weight:600}

.konsul-article{background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden;margin-bottom:14px}
.ka-img{height:100px;background:linear-gradient(135deg,#e0f2fe,#cffafe);display:flex;align-items:center;justify-content:center;font-size:42px}
.ka-body{padding:14px}
.ka-cat{font-size:10px;font-weight:700;color:var(--mint);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px}
.ka-title{font-size:14px;font-weight:600;color:var(--text);margin-bottom:5px;line-height:1.4}
.ka-desc{font-size:12px;color:var(--muted);line-height:1.5}

.konsul-panel{display:flex;flex-direction:column;gap:14px}
.kp-card{background:#fff;border-radius:14px;border:1px solid var(--border);overflow:hidden}
.kp-header{background:linear-gradient(130deg,#1565C0,var(--navy2));padding:18px 20px;color:#fff}
.kp-header h3{font-size:15px;font-weight:700;margin-bottom:4px}
.kp-header p{font-size:12px;color:rgba(255,255,255,.7)}
.fast24-badge{display:inline-flex;align-items:center;gap:5px;background:var(--mint);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;margin-bottom:8px}
.kp-body{padding:18px}
.kp-stat{display:flex;gap:8px;margin-bottom:14px}
.kp-stat-box{flex:1;background:var(--bg);border-radius:10px;padding:12px;text-align:center}
.kp-stat-n{font-size:18px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}
.kp-stat-l{font-size:10.5px;color:var(--muted);margin-top:2px}
.kp-stat-s{font-size:10px;color:var(--mint);margin-top:2px;font-weight:600}

/* KONSULTASI MODAL */
.contact-row{display:flex;align-items:center;gap:12px;padding:14px;background:var(--bg);border-radius:10px;margin-bottom:10px}
.ct-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.ct-info p{font-size:12px;color:var(--muted);margin-bottom:2px}
.ct-info strong{font-size:14.5px;color:var(--text)}
.hours-badge{background:#FEF9C3;color:#92400E;padding:10px 14px;border-radius:10px;font-size:12.5px;font-weight:500;display:flex;align-items:center;gap:7px;margin-bottom:18px}

/* ===================== PROFILE ===================== */
.profile-layout{display:grid;grid-template-columns:300px 1fr;gap:20px}
.profile-card{background:#fff;border-radius:14px;border:1px solid var(--border);padding:24px;text-align:center}
.pf-av{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--navy),var(--mint));display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;color:#fff;margin:0 auto 12px;font-family:'Poppins',sans-serif}
.pf-name{font-size:18px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}
.pf-meta{font-size:12.5px;color:var(--muted);margin-top:4px}
.pf-edit{margin-top:14px;padding:9px 22px;background:var(--navy);color:#fff;border:none;border-radius:var(--rb);font-size:12.5px;font-weight:600;font-family:'Poppins',sans-serif;transition:.15s}
.pf-edit:hover{background:var(--navy2)}

.info-card{background:#fff;border-radius:14px;border:1px solid var(--border);padding:22px;margin-bottom:14px}
.ic-title{font-size:15px;font-weight:700;color:var(--navy);margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);font-family:'Poppins',sans-serif}
.ic-row{display:flex;justify-content:space-between;align-items:flex-start;padding:9px 0;border-bottom:1px solid var(--bg)}
.ic-row:last-child{border-bottom:none}
.ic-lbl{font-size:12.5px;color:var(--muted)}
.ic-val{font-size:13px;font-weight:500;color:var(--text);text-align:right;max-width:55%}

.rx-item-pf{display:flex;justify-content:space-between;align-items:center;padding:12px;background:var(--bg);border-radius:10px;margin-bottom:8px}
.keras-tag{background:#FEE2E2;color:#991B1B;padding:2px 9px;border-radius:6px;font-size:10.5px;font-weight:700}
.summ-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px}
.summ-box{background:var(--bg);border-radius:10px;padding:18px;text-align:center}
.summ-n{font-size:26px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}
.summ-l{font-size:11px;color:var(--muted);margin-top:3px}
.free-konsul{
  background:linear-gradient(130deg,var(--mint),#0fa88d);
  border-radius:12px;padding:18px 22px;display:flex;align-items:center;justify-content:space-between;
}
.fk-text h3{font-size:15px;font-weight:700;color:#fff}
.fk-text p{font-size:12px;color:rgba(255,255,255,.8);margin-top:2px}
.btn-white{padding:9px 20px;background:#fff;color:var(--mint);border:none;border-radius:var(--rb);font-size:12.5px;font-weight:700;font-family:'Poppins',sans-serif;white-space:nowrap;transition:.15s}
.btn-white:hover{background:rgba(255,255,255,.9)}

/* ===================== CART ===================== */
.cart-layout{display:grid;grid-template-columns:1fr 340px;gap:20px}
.cart-section{background:#fff;border-radius:14px;border:1px solid var(--border);padding:22px}
.cart-item{display:flex;gap:14px;padding:16px 0;border-bottom:1px solid var(--bg)}
.cart-item:last-child{border-bottom:none}
.ci-img{width:72px;height:72px;border-radius:10px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:var(--muted);flex-shrink:0;text-align:center;padding:4px}
.ci-info{flex:1}
.ci-name{font-size:14px;font-weight:600;margin-bottom:2px;font-family:'Poppins',sans-serif}
.ci-sub{font-size:12px;color:var(--muted);margin-bottom:8px}
.ci-price{font-size:13.5px;font-weight:700;color:var(--navy)}
.qty-ctrl{display:flex;align-items:center;gap:0;border:1.5px solid var(--border);border-radius:8px;overflow:hidden;width:fit-content}
.qb{width:30px;height:28px;border:none;background:var(--bg);font-size:15px;font-weight:700;color:var(--navy);transition:.15s}
.qb:hover{background:var(--navy);color:#fff}
.qn{width:36px;height:28px;display:flex;align-items:center;justify-content:center;font-size:13.5px;font-weight:600;border-left:1px solid var(--border);border-right:1px solid var(--border)}
.ci-right{display:flex;flex-direction:column;align-items:flex-end;justify-content:space-between}
.ci-total{font-size:14.5px;font-weight:700;color:var(--mint)}
.del-btn{background:none;border:none;color:#ddd;font-size:17px;transition:.15s}
.del-btn:hover{color:var(--red)}
.continue-shop{background:none;border:none;color:var(--mint);font-size:13px;font-weight:500;padding:0;display:flex;align-items:center;gap:4px;margin-top:14px}

.summary-box-cart{background:#fff;border-radius:14px;border:1px solid var(--border);padding:22px;height:fit-content;position:sticky;top:80px}
.sb-title{font-size:17px;font-weight:700;color:var(--navy);margin-bottom:18px;font-family:'Poppins',sans-serif}
.sb-row{display:flex;justify-content:space-between;font-size:13.5px;color:var(--muted);margin-bottom:11px}
.sb-row.total{color:var(--text);font-weight:700;font-size:15px;padding-top:11px;border-top:1.5px solid var(--border);margin-top:2px}
.notes-ta{width:100%;padding:11px;border:1.5px solid var(--border);border-radius:var(--rb);font-size:12.5px;resize:none;outline:none;font-family:'Inter',sans-serif;color:var(--text);margin:14px 0;transition:.15s}
.notes-ta:focus{border-color:var(--mint)}
.lanjut-btn{width:100%;padding:13px;background:var(--mint);color:#fff;border:none;border-radius:var(--rb);font-size:14px;font-weight:600;font-family:'Poppins',sans-serif;transition:.15s;display:flex;align-items:center;justify-content:center;gap:6px}
.lanjut-btn:hover{background:var(--mint2)}
.rx-note{font-size:11.5px;color:var(--muted);text-align:center;margin-top:10px;line-height:1.5}

/* ===================== PAYMENT MODAL ===================== */
.pay-methods{display:flex;flex-direction:column;gap:8px;margin-bottom:18px}
.pm{border:1.5px solid var(--border);border-radius:10px;padding:12px 16px;display:flex;align-items:center;gap:12px;transition:.15s}
.pm:hover,.pm.sel{border-color:var(--navy);background:rgba(21,101,192,.04)}
.pm-icon{width:40px;height:40px;border-radius:10px;background:var(--bg);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.pm-info{flex:1}
.pm-name{font-size:13.5px;font-weight:600;color:var(--text)}
.pm-desc{font-size:11.5px;color:var(--muted)}
.pm-radio{width:18px;height:18px;border-radius:50%;border:2px solid var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:.15s}
.pm.sel .pm-radio{border-color:var(--navy)}
.pm.sel .pm-radio::after{content:'';width:8px;height:8px;border-radius:50%;background:var(--navy)}
.item-list-pay{border:1px solid var(--border);border-radius:10px;overflow:hidden;margin-bottom:14px}
.ilp-item{display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid var(--bg);font-size:13px}
.ilp-item:last-child{border-bottom:none}
.pay-total{display:flex;justify-content:space-between;font-size:15px;font-weight:700;color:var(--navy);padding:12px 0}

/* ===================== RECEIPT ===================== */
.receipt-wrap{max-width:580px;margin:0 auto}
.receipt-card{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 8px 32px rgba(21,101,192,.10)}
.rc-header{background:linear-gradient(135deg,var(--mint),#0fa88d);padding:36px;text-align:center;color:#fff}
.rc-check{width:72px;height:72px;background:rgba(255,255,255,.25);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:32px}
.rc-header h1{font-size:22px;font-weight:700;margin-bottom:4px}
.rc-header p{font-size:13px;opacity:.85}
.rc-body{padding:28px}
.rc-sec-title{font-size:14px;font-weight:700;color:var(--navy);margin-bottom:12px;font-family:'Poppins',sans-serif}
.rc-row{display:flex;justify-content:space-between;align-items:flex-start;padding:8px 0;border-bottom:1px solid var(--bg)}
.rc-row:last-child{border-bottom:none}
.rc-lbl{font-size:12.5px;color:var(--muted)}
.rc-val{font-size:13px;font-weight:500;color:var(--text);text-align:right}
.rc-total-val{font-size:17px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}
.rc-actions{display:flex;gap:10px;padding:0 28px 24px}
.rc-actions button{flex:1;padding:12px;border-radius:var(--rb);font-size:13.5px;font-weight:600;font-family:'Poppins',sans-serif;transition:.15s}
.btn-dl{background:var(--navy);color:#fff;border:none}
.btn-dl:hover{background:var(--navy2)}
.btn-prt{background:transparent;color:var(--navy);border:2px solid var(--navy)}
.btn-prt:hover{background:var(--navy);color:#fff}
.btn-back-d{width:calc(100% - 56px);margin:0 28px 28px;padding:12px;background:var(--mint);color:#fff;border:none;border-radius:var(--rb);font-size:14px;font-weight:600;font-family:'Poppins',sans-serif;transition:.15s}
.btn-back-d:hover{background:var(--mint2)}

/* ===================== NOTIFICATION ===================== */
.toast{position:fixed;bottom:24px;right:24px;background:#1f2937;color:#fff;padding:13px 18px;border-radius:12px;font-size:13.5px;font-weight:500;z-index:9999;display:flex;align-items:center;gap:9px;transform:translateY(80px);opacity:0;transition:.38s cubic-bezier(.4,0,.2,1);max-width:320px;pointer-events:none}
.toast.show{transform:translateY(0);opacity:1}
.toast.success{background:var(--green)}
.toast.error{background:var(--red)}

/* SCROLLBAR */
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}

/* ===================== PRINT ===================== */
@media print {
  .topnav, .sidebar, .app-footer, .rc-actions, .btn-back-d,
  .tn-logout, .nd-wrap, .toast { display:none !important; }
  .app-body { display:block !important; }
  .main { overflow:visible !important; }
  #pg-receipt { display:block !important; padding:0 !important; }
  .receipt-wrap { max-width:100% !important; }
  .receipt-card { box-shadow:none !important; border-radius:0 !important; }
  body { background:#fff !important; }
}

/* NOTIF DROPDOWN */
.nd-wrap{position:relative}
.nd{position:absolute;right:0;top:calc(100% + 8px);width:300px;background:#fff;border-radius:14px;border:1px solid var(--border);box-shadow:0 8px 24px rgba(21,101,192,.10);display:none;z-index:300;overflow:hidden}
.nd.open{display:block}
.nd-head{padding:14px 18px;border-bottom:1px solid var(--border);font-size:14.5px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif}
.nd-item{padding:12px 18px;display:flex;gap:10px;border-bottom:1px solid var(--bg);cursor:pointer;transition:.12s}
.nd-item:hover{background:var(--bg)}
.nd-dot{width:7px;height:7px;border-radius:50%;background:var(--mint);flex-shrink:0;margin-top:4px}
.nd-text{font-size:12.5px;color:var(--text);line-height:1.5}
.nd-time{font-size:11px;color:var(--muted);margin-top:2px}

@media(max-width:900px){
  .sidebar{display:none}
  .edu-grid,.prod-grid{grid-template-columns:repeat(2,1fr)}
  .konsul-layout,.profile-layout,.cart-layout{grid-template-columns:1fr}
  .up-layout{grid-template-columns:1fr}
  .dash-hero{flex-direction:column;gap:18px}
  .dh-stats{flex-wrap:wrap}
}
@media(max-width:600px){
  .edu-grid,.prod-grid{grid-template-columns:1fr}
  .frow{grid-template-columns:1fr}
}
</style>
</head>
<body>

<!-- ========== LANDING / HOMEPAGE ========== -->
<div id="landing">

  <!-- HOME NAVBAR — mengikuti style topnav app -->
  <nav class="home-nav">
    <span class="hn-logo">Medi<span>sync</span></span>
    <div class="hn-links">
      <button class="hn-link act" onclick="showToast('Silakan login untuk mengakses Katalog','')">Katalog</button>
      <button class="hn-link" onclick="showToast('Silakan login untuk mengakses Resep','')">Resep</button>
      <button class="hn-link" onclick="showToast('Silakan login untuk mengakses Edukasi','')">Edukasi</button>
      <button class="hn-link" onclick="openM('m-konsultasi')">Konsultasi</button>
      <button class="hn-link" onclick="openM('m-login')">Profil</button>
    </div>
    <div class="hn-search">
      <span class="hn-search-ic">🔍</span>
      <input type="text" placeholder="Cari...">
    </div>
    <div class="hn-btns">
      <button class="hn-btn-login" onclick="openM('m-login')">Login</button>
      <button class="hn-btn-reg" onclick="openM('m-register')">Register</button>
    </div>
  </nav>

  <!-- HERO -->
  <div style="background:#fff;padding:0 0 0 0">
    <div style="max-width:1140px;margin:0 auto;padding:48px 60px 0;display:flex;align-items:flex-end;gap:36px">
      <div class="hh-left">
        <h1>Layanan Kesehatan<br><span>Terintegrasi untuk Anda</span></h1>
        <p>Layanan farmasi digital terpadu untuk semua kebutuhan obat Anda, konsultasi dokter, dan pemantauan kesehatan dalam satu platform yang terinterkoneksi.</p>
        <div class="hh-search">
          <input type="text" placeholder="Cari Obat, Suplemen, atau Dokter">
          <button>Cari</button>
        </div>
      </div>
      <div class="hh-right">
        <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=680&q=80" alt="Apoteker MediSync" onerror="this.style.background='linear-gradient(135deg,#e0f7f4,#dbeafe)';this.style.minHeight='268px'">
        <div class="hh-badge">
          <div class="hh-badge-icon">💊</div>
          <div class="hh-badge-text">
            <div>Tersedia</div>
            <div>Teman Medis</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- BODY CONTENT -->
  <div style="background:var(--bg);flex:1">
    <div class="home-body">

      <!-- KATEGORI LAYANAN -->
      <div style="margin-bottom:32px">
        <div class="hs-row">
          <div class="hs-title">Kategori Layanan</div>
          <a class="hs-all" onclick="openM('m-login')">Lihat Semua →</a>
        </div>
        <div class="cat-grid-home">
          <div class="cat-card-home" onclick="openM('m-login')">
            <div class="cch-icon" style="background:#dbeafe">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="#1d4ed8" stroke-width="1.8" stroke-linecap="round"/></svg>
            </div>
            <div class="cch-name">Resep</div>
            <div class="cch-desc">Tebus resep & obat rutin</div>
          </div>
          <div class="cat-card-home" onclick="openM('m-login')">
            <div class="cch-icon" style="background:#dcfce7">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#15803d" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="cch-name">Edukasi</div>
            <div class="cch-desc">Sumber kesehatan & ensiklopedia</div>
          </div>
          <div class="cat-card-home" onclick="openM('m-konsultasi')">
            <div class="cch-icon" style="background:#f3e8ff">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" stroke="#7c3aed" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="cch-name">Konsultasi</div>
            <div class="cch-desc">Saran medis secara online</div>
          </div>
          <div class="cat-card-home" onclick="openM('m-login')">
            <div class="cch-icon" style="background:#fff7ed">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke="#c2410c" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="cch-name">Profil</div>
            <div class="cch-desc">Kelola informasi kesehatan Anda</div>
          </div>
        </div>
      </div>

      <!-- PENAWARAN SPESIAL -->
      <div style="margin-bottom:40px">
        <div class="hs-row">
          <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:16px">🔥</span>
            <div class="hs-title">Penawaran Spesial</div>
          </div>
        </div>
        <div class="promo-grid">
          <div class="promo-card" onclick="openM('m-login')">
            <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=600&q=80" alt="Promo Obat">
            <div class="promo-overlay"></div>
            <div class="promo-body">
              <span class="promo-badge">PROMO OBATAN</span>
              <div class="promo-title">Dapatkan 70% pada<br>semua obat</div>
              <div class="promo-sub">Penghematan luar biasa untuk obat-obatan pilihan</div>
              <button class="promo-btn" onclick="event.stopPropagation();openM('m-login')">Beli Kuponi</button>
            </div>
          </div>
          <div class="promo-card" onclick="openM('m-login')">
            <img src="https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=600&q=80" alt="Konsultasi Dokter">
            <div class="promo-overlay"></div>
            <div class="promo-body">
              <span class="promo-badge promo-badge-mint">KONSULTASI GRATIS</span>
              <div class="promo-title">Konsultasi<br>Gratis</div>
              <div class="promo-sub">Untuk pengguna baru yang pertama kali bergabung</div>
              <button class="promo-btn promo-btn-mint" onclick="event.stopPropagation();openM('m-register')">Daftar Sekarang</button>
            </div>
          </div>
        </div>
      </div>

      <!-- PRODUK POPULER -->
      <div style="margin-bottom:36px">
        <div class="hs-row">
          <div>
            <div class="hs-title">Produk Populer</div>
            <div style="font-size:12.5px;color:var(--muted);margin-top:2px">Pilihan terbaik untuk kesehatan keluarga Anda.</div>
          </div>
          <div style="display:flex;gap:6px">
            <button class="hps-nav" onclick="scrollHomeProds(-1)">‹</button>
            <button class="hps-nav" onclick="scrollHomeProds(1)">›</button>
          </div>
        </div>
        <div class="hps-wrap" id="home-prods"></div>
      </div>

      <!-- NEWSLETTER -->
      <div class="newsletter-sec">
        <div class="nl-left">
          <h3>Tetap Sehat dengan Tips Mingguan</h3>
          <p>Dapatkan informasi kesehatan untuk alat pilma terkena langsung di inbox Anda.</p>
        </div>
        <div class="nl-right">
          <input type="email" placeholder="Masukkan alamat email Anda">
          <button onclick="showToast('Terima kasih sudah berlangganan! 🎉','success')">Berlangganan</button>
        </div>
      </div>

    </div><!-- end home-body -->

    <!-- HOME FOOTER -->
    <footer class="home-footer">
      <div class="hf-grid">
        <div class="hf-brand">
          <span class="hn-logo">Medi<span>sync</span></span>
          <p>© 2025 Medisync. Konten Kesehatan Terpercaya di Anda, Bersertifikat & Berkualitas Tinggi.</p>
          <div class="hf-socials" style="margin-top:14px">
            <div class="hf-social">𝕏</div>
            <div class="hf-social">f</div>
            <div class="hf-social">in</div>
          </div>
        </div>
        <div class="hf-col">
          <h4>Layanan Kami</h4>
          <a>Tebus Resep</a>
          <a>Konsultasi</a>
          <a>Edukasi Obat</a>
          <a>Kebijakan Privasi</a>
        </div>
        <div class="hf-col">
          <h4>Pusat Bantuan</h4>
          <a>Halaman Dukungan</a>
          <a>Pertanyaan Umum</a>
          <a>Mitra Dokter</a>
        </div>
        <div class="hf-col">
          <h4>Kontak Kami</h4>
          <a>Jl. Kesehatan No. 123, Jakarta Pusat</a>
          <a>support@medisync.co.id</a>
          <a>(021) 1234-5678</a>
        </div>
      </div>
      <div class="hf-bottom">
        <span>© 2025 MediSync — Apotek Digital Terpercaya Indonesia</span>
      </div>
    </footer>

  </div><!-- end bg wrapper -->
</div>

<!-- ========== MODAL REGISTER ========== -->
<div id="m-register" class="modal-ov">
  <div class="mc">
    <button class="mc-close" onclick="closeM('m-register')">✕</button>
    <h2>Buat Akun Baru</h2>
    <p class="mc-sub">Bergabunglah dengan Medisync</p>
    <div class="fg"><label>Nama Lengkap</label><input type="text" id="r-nama" placeholder="Nama lengkap Anda"></div>
    <div class="fg"><label>Email</label><input type="email" id="r-email" placeholder="nama@email.com"></div>
    <div class="frow">
      <div class="fg"><label>Nomor WhatsApp</label><input type="tel" id="r-wa" placeholder="08xxxxxxxxxx"></div>
      <div class="fg"><label>Tanggal Lahir</label><input type="date" id="r-dob"></div>
    </div>
    <div class="fg"><label>Jenis Kelamin</label><select id="r-gender"><option value="">Pilih</option><option>Laki-laki</option><option>Perempuan</option></select></div>
    <div class="fg"><label>Password</label><div class="iw"><input type="password" id="r-pass" placeholder="Minimal 8 karakter"><button class="eye" onclick="togglePw('r-pass',this)">👁</button></div></div>
    <div class="fg"><label>Konfirmasi Password</label><div class="iw"><input type="password" id="r-pass2" placeholder="Ulangi password"><button class="eye" onclick="togglePw('r-pass2',this)">👁</button></div></div>
    <button class="btn-full bf-navy" onclick="doRegister()">Daftar Sekarang</button>
    <div class="mc-link">Sudah punya akun? <a onclick="switchM('m-register','m-login')">Masuk</a></div>
  </div>
</div>

<!-- ========== MODAL LOGIN ========== -->
<div id="m-login" class="modal-ov">
  <div class="mc">
    <button class="mc-close" onclick="closeM('m-login')">✕</button>
    <h2>Selamat Datang</h2>
    <p class="mc-sub">Masuk ke akun Medisync Anda</p>
    <div class="fg"><label>Email atau Nomor HP</label><input type="text" id="l-email" placeholder="nama@email.com"></div>
    <div class="fg"><label>Password</label><div class="iw"><input type="password" id="l-pass" placeholder="Password Anda"><button class="eye" onclick="togglePw('l-pass',this)">👁</button></div></div>
    <div class="chk-row">
      <label class="chk-lbl"><input type="checkbox"> Ingat Saya</label>
      <a class="forgot">Lupa Password?</a>
    </div>
    <button class="btn-full bf-navy" onclick="doLogin()">Masuk</button>
    <div class="divider">atau</div>
    <button class="btn-google" onclick="doLogin()">
      <svg class="g-icon" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
      Lanjut dengan Google
    </button>
    <div class="mc-link">Belum punya akun? <a onclick="switchM('m-login','m-register')">Daftar</a></div>
  </div>
</div>

<!-- ========== WARNING OBAT KERAS ========== -->
<div id="m-warning" class="modal-ov">
  <div class="mc" style="max-width:400px">
    <div class="warn-ic">⚠️</div>
    <h3 class="warn-title">Perhatian — Obat Keras</h3>
    <p class="warn-msg">Obat ini termasuk <strong>Obat Keras</strong> yang memerlukan resep dokter yang valid. Silakan upload resep atau konsultasikan dengan apoteker kami.</p>
    <button class="btn-full bf-navy" onclick="closeM('m-warning');showPg('resep')">📄 Upload Resep Dokter</button>
    <button class="btn-full bf-mint" onclick="closeM('m-warning');showPg('konsultasi')">💬 Konsultasi Apoteker</button>
    <button class="btn-full bf-ghost" onclick="closeM('m-warning')">Batal</button>
  </div>
</div>

<!-- ========== MODAL KONSULTASI ========== -->
<div id="m-konsultasi" class="modal-ov">
  <div class="mc" style="max-width:420px">
    <button class="mc-close" onclick="closeM('m-konsultasi')">✕</button>
    <h2 style="margin-bottom:18px">Konsultasi Apoteker</h2>
    <div class="contact-row">
      <div class="ct-icon" style="background:#DCFCE7">💬</div>
      <div class="ct-info"><p>WhatsApp</p><strong>+62 812-3456-7890</strong></div>
    </div>
    <div class="contact-row">
      <div class="ct-icon" style="background:#DBEAFE">📞</div>
      <div class="ct-info"><p>Telepon</p><strong>(021) 555-0123</strong></div>
    </div>
    <div class="hours-badge">⏰ Senin – Minggu: 08.00 – 22.00</div>
    <button class="btn-full bf-wa" onclick="closeM('m-konsultasi');showToast('Membuka WhatsApp...','success')">💬 Chat via WhatsApp</button>
    <button class="btn-full bf-ghost" onclick="closeM('m-konsultasi')">Tutup</button>
  </div>
</div>

<!-- ========== MODAL KONFIRMASI PESANAN ========== -->
<div id="m-payment" class="modal-ov">
  <div class="mc" style="max-width:480px">
    <button class="mc-close" onclick="closeM('m-payment')">✕</button>
    <h2 style="margin-bottom:4px">Konfirmasi Pesanan</h2>
    <p class="mc-sub">Pilih metode pembayaran</p>
    <div class="item-list-pay" id="pay-items"></div>
    <div style="font-size:13px;font-weight:600;color:var(--navy);margin-bottom:12px">Metode Pembayaran</div>
    <div class="pay-methods">
      <div class="pm sel" onclick="selPay(this)">
        <div class="pm-icon">📱</div>
        <div class="pm-info"><div class="pm-name">QRIS</div><div class="pm-desc">Scan & bayar dengan semua e-wallet</div></div>
        <div class="pm-radio"></div>
      </div>
      <div class="pm" onclick="selPay(this)">
        <div class="pm-icon">🏦</div>
        <div class="pm-info"><div class="pm-name">Transfer Bank</div><div class="pm-desc">BCA, BNI, Mandiri, BRI</div></div>
        <div class="pm-radio"></div>
      </div>
      <div class="pm" onclick="selPay(this)">
        <div class="pm-icon">💳</div>
        <div class="pm-info"><div class="pm-name">Virtual Account</div><div class="pm-desc">Bayar via ATM atau m-banking</div></div>
        <div class="pm-radio"></div>
      </div>
      <div class="pm" onclick="selPay(this)">
        <div class="pm-icon">📲</div>
        <div class="pm-info"><div class="pm-name">E-Wallet</div><div class="pm-desc">GoPay, OVO, Dana, ShopeePay</div></div>
        <div class="pm-radio"></div>
      </div>
    </div>
    <div class="pay-total"><span>Total Tagihan</span><span id="pay-total-val">Rp 0</span></div>
    <button class="btn-full bf-green" onclick="doPayment()">✅ Konfirmasi & Bayar</button>
  </div>
</div>

<!-- ========== APP ========== -->
<div id="app" style="display:none;flex-direction:column;min-height:100vh">

  <!-- TOP NAV -->
  <nav class="topnav">
    <span class="tn-logo">Medi<span>sync</span></span>
    <div class="tn-search">
      <span class="tn-search-ic">🔍</span>
      <input type="text" placeholder="Search medicines..." oninput="searchProds(this.value)">
    </div>
    <div class="tn-links">
      <button class="tn-link act" id="nav-katalog" onclick="showPg('dashboard');setNav(this)">Katalog</button>
      <button class="tn-link" id="nav-resep" onclick="showPg('resep');setNav(this)">Resep</button>
      <button class="tn-link" id="nav-edukasi" onclick="showPg('edukasi');setNav(this)">Edukasi</button>
      <button class="tn-link" id="nav-konsultasi" onclick="showPg('konsultasi');setNav(this)">Konsultasi</button>
      <button class="tn-link" id="nav-profil" onclick="showPg('profile');setNav(this)">Profil</button>
    </div>
    <div class="nd-wrap">
      <button class="tn-icon" onclick="toggleND()" title="Notifikasi">🔔<span class="tn-badge">3</span></button>
      <div class="nd" id="nd">
        <div class="nd-head">Notifikasi</div>
        <div class="nd-item"><div class="nd-dot"></div><div><div class="nd-text">Resep Anda telah diverifikasi</div><div class="nd-time">2 menit lalu</div></div></div>
        <div class="nd-item"><div class="nd-dot"></div><div><div class="nd-text">Pesanan #MS-99210 sedang disiapkan</div><div class="nd-time">15 menit lalu</div></div></div>
        <div class="nd-item"><div class="nd-dot"></div><div><div class="nd-text">Pengingat: konsumsi Amlodipin pukul 20:00</div><div class="nd-time">1 jam lalu</div></div></div>
      </div>
    </div>
    <button class="tn-icon" onclick="showPg('cart')" title="Keranjang">🛒<span class="tn-badge" id="cart-badge">2</span></button>
    <button class="tn-logout" onclick="doLogout()">Logout</button>
  </nav>

  <div class="app-body">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="main-sidebar">
      <div id="sidebar-katalog" style="padding:18px 16px">
        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:12px">KATEGORI</div>
        <div style="display:flex;flex-direction:column;gap:2px" id="cat-grid">
          <label class="sb-cat-item" onclick="filterCatChk('semua',this)">
            <span class="sb-cat-chk act" id="chk-semua">✓</span>
            <span class="sb-cat-lbl">Semua</span>
          </label>
          <!-- kategori lain dirender otomatis oleh JS dari /api/kategori -->
        </div>
        <button onclick="resetFilters()" style="width:100%;margin-top:14px;padding:8px;background:none;border:1.5px solid var(--border);border-radius:8px;font-size:11.5px;color:var(--muted);cursor:pointer;font-family:'Inter',sans-serif;transition:.15s;font-weight:500" onmouseover="this.style.borderColor='var(--navy)';this.style.color='var(--navy)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)'">↺ Reset</button>
      </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

      <!-- ===== DASHBOARD ===== -->
      <div id="pg-dashboard" class="pg act">
        <div style="padding:24px 28px">
          <!-- Hero -->
          <div class="dash-hero">
            <div class="dh-bg1"></div><div class="dh-bg2"></div>
            <div class="dh-left">
              <div class="dh-greet">Selamat datang kembali 👋</div>
              <div class="dh-name">Halo, <span id="user-name">astril</span></div>
              <div class="dh-sub">Pantau resep dan jadwal obat Anda setiap hari bersama Medisync.</div>
            </div>
          </div>

          <!-- Profile bar -->
          <div style="background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 22px;display:flex;align-items:center;gap:20px;margin-bottom:18px;flex-wrap:wrap">
            <div style="display:flex;align-items:center;gap:12px;min-width:180px">
              <div style="width:46px;height:46px;border-radius:50%;background:linear-gradient(135deg,#c7d2fe,#a5b4fc);display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:var(--navy);flex-shrink:0;overflow:hidden">
                <img src="https://api.dicebear.com/7.x/adventurer/svg?seed=astri&backgroundColor=c7d2fe" style="width:100%;height:100%;object-fit:cover" onerror="this.style.display='none'">
              </div>
              <div>
                <div style="font-size:14px;font-weight:700;color:var(--text)" id="katalog-user-name">astri</div>
                <div style="font-size:11.5px;color:var(--muted)">Pengambilan: Online</div>
                <div style="font-size:11.5px;color:var(--muted)" id="katalog-user-phone">089604261478</div>
              </div>
            </div>
            <div style="width:1px;height:40px;background:var(--border)"></div>
            <div style="text-align:center;padding:0 12px">
              <div style="font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;font-weight:600;margin-bottom:3px">PESANAN AKTIF</div>
              <div style="font-size:24px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif">02</div>
            </div>
            <div style="width:1px;height:40px;background:var(--border)"></div>
            <div style="text-align:center;padding:0 12px">
              <div style="font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;font-weight:600;margin-bottom:3px">KONSULTASI</div>
              <div style="font-size:24px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif">01</div>
            </div>
            <div style="width:1px;height:40px;background:var(--border)"></div>
            <div style="text-align:center;padding:0 12px">
              <div style="font-size:10.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;font-weight:600;margin-bottom:3px">REWARD POINTS</div>
              <div style="font-size:24px;font-weight:700;color:var(--mint);font-family:'Poppins',sans-serif">1.250</div>
            </div>
          </div>

          <!-- Katalog header -->
          <div class="sec-row" style="margin-bottom:16px">
            <div class="sec-title" id="katalog-title">Semua Obat <span style="font-size:14px;font-weight:500;color:var(--muted)" id="katalog-count">(10 produk)</span></div>
            <div style="font-size:12.5px;color:var(--muted);display:flex;align-items:center;gap:6px">
              <span style="font-size:13px">⇅</span> Urutkan: <span style="color:var(--navy);font-weight:600">Terpopuler</span>
            </div>
          </div>

          <div class="prod-grid" id="prod-grid"></div>
        </div>
      </div>

      <!-- ===== EDUKASI ===== -->
      <div id="pg-edukasi" class="pg">
        <div style="padding:24px 28px">
          <div style="text-align:center;margin-bottom:24px">
            <h2 style="font-size:24px;font-weight:700;color:var(--navy);margin-bottom:6px">Edukasi Kesehatan</h2>
            <p style="font-size:13.5px;color:var(--muted);max-width:500px;margin:0 auto;line-height:1.6">Pelajari berbagai topik penyakit dan cara pencegahan melalui Medisync<br>medis yang terkurasi dan mudah dipahami.</p>
          </div>
          <div class="edu-grid">
            <div class="edu-card"><div class="edu-ic" style="background:#FEE2E2">🤧</div><h3>Flu & Pilek</h3><p>Kenali cara mengobati sendiri gejala flu yang sudah tersebar lebih terasa lebih ringan dari biasanya dan lebih lanjut...</p><div class="edu-link">Selengkapnya...</div></div>
            <div class="edu-card"><div class="edu-ic" style="background:#FEF9C3">🌡️</div><h3>Demam</h3><p>Pahami cara dalam benar menangani demam secara efektif. Pelajari langkah-langkah pertolongan yang tepat dan kapan harus ke...</p><div class="edu-link">Selengkapnya...</div></div>
            <div class="edu-card"><div class="edu-ic" style="background:#DBEAFE">❤️</div><h3>Hipertensi</h3><p>Informasi lengkap tentang hipertensi yang sangat berguna untuk mencegah komplikasi serius pada tekanan darah tinggi Anda...</p><div class="edu-link">Selengkapnya...</div></div>
            <div class="edu-card"><div class="edu-ic" style="background:#DCFCE7">💉</div><h3>Diabetes</h3><p>Pelajari informasi tentang manajemen diabetes tipe 1 dan tipe 2, informasi lengkap mengenai kadar gula darah dan cara...</p><div class="edu-link">Selengkapnya...</div></div>
            <div class="edu-card"><div class="edu-ic" style="background:#EDE9FE">🫁</div><h3>Asma</h3><p>Pelajari cara menggunakan inhaler dengan benar artikel untuk mengobati asma, termasuk cara menghindari serangan...</p><div class="edu-link">Selengkapnya...</div></div>
            <div class="edu-card"><div class="edu-ic" style="background:#FFF7ED">🫄</div><h3>Maag / GERD</h3><p>Tips pola makan penting untuk menjaga daya tahan tubuh di tengah kondisi iklim musim yang sedang atau tidak menentu...</p><div class="edu-link">Selengkapnya...</div></div>
          </div>
          <div class="edu-hero">
            <div class="eh-left">
              <h2>Konsultasi dengan Ahli</h2>
              <p>Masih bingung dengan kondisi yang Anda alami? Apoteker dan Dokter kami siap membantu Anda mendapatkan informasi kesehatan yang akurat dan aman.</p>
              <button class="btn-full bf-green" style="width:auto;padding:12px 26px;display:inline-block;margin-top:4px" onclick="openM('m-konsultasi')">Tanya Farmasi Sekarang →</button>
            </div>
            <div class="eh-doc">👩‍⚕️</div>
          </div>
        </div>
      </div>

      <!-- ===== KONSULTASI ===== -->
      <div id="pg-konsultasi" class="pg">
        <div style="padding:24px 28px">
          <div class="pg-head" style="margin-bottom:20px">
            <h2 class="pg-title">Konsultasi</h2>
          </div>
          <!-- Hubungi Sekarang CTA -->
          <div style="background:linear-gradient(130deg,#1565C0,#1976D2);border-radius:16px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;color:#fff">
            <div>
              <div style="font-size:12px;color:rgba(255,255,255,.6);margin-bottom:4px">⚡ Layanan 24 Jam</div>
              <h3 style="font-size:20px;font-weight:700;margin-bottom:6px">Butuh Bantuan Apoteker?</h3>
              <p style="font-size:13px;color:rgba(255,255,255,.7);max-width:400px">Apoteker profesional kami siap membantu kapan saja. Respons rata-rata &lt;5 menit.</p>
            </div>
            <button class="btn-full bf-wa" style="width:auto;padding:13px 28px;white-space:nowrap;flex-shrink:0" onclick="openM('m-konsultasi')">💬 Hubungi Sekarang</button>
          </div>
          <!-- 3 Cards -->
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
            <div class="konsul-article" style="cursor:pointer">
              <div class="ka-img" style="background:linear-gradient(135deg,#e0f2fe,#cffafe);height:120px">💊</div>
              <div class="ka-body" style="padding:18px">
                <div class="ka-cat">EDUKASI</div>
                <div class="ka-title" style="font-size:15px;margin-bottom:8px">Edukasi Farmasi</div>
                <div class="ka-desc">Pelajari cara konsumsi obat yang benar, efek samping, dan informasi kesehatan terkurasi dari apoteker kami.</div>
                <div style="margin-top:12px"><button class="btn-full bf-mint" style="padding:9px 14px;font-size:12.5px" onclick="showPg('edukasi')">Lihat Artikel →</button></div>
              </div>
            </div>
            <div class="konsul-article" style="cursor:pointer">
              <div class="ka-img" style="background:linear-gradient(135deg,#fef9c3,#fde68a);height:120px">🌿</div>
              <div class="ka-body" style="padding:18px">
                <div class="ka-cat">NUTRISI</div>
                <div class="ka-title" style="font-size:15px;margin-bottom:8px">Konsultasi Nutrisi</div>
                <div class="ka-desc">Tanya soal suplemen, vitamin, dan pola makan sehat bersama apoteker & ahli gizi kami secara langsung.</div>
                <div style="margin-top:12px"><button class="btn-full bf-mint" style="padding:9px 14px;font-size:12.5px" onclick="openM('m-konsultasi')">Konsultasi →</button></div>
              </div>
            </div>
            <div class="konsul-article" style="cursor:pointer">
              <div class="ka-img" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0);height:120px">🏥</div>
              <div class="ka-body" style="padding:18px">
                <div class="ka-cat">LAYANAN</div>
                <div class="ka-title" style="font-size:15px;margin-bottom:8px">Layanan 24 Jam</div>
                <div class="ka-desc">Nikmati kemudahan farmasi digital kami yang siap melayani kebutuhan kesehatan Anda setiap saat, tanpa henti.</div>
                <div style="margin-top:12px"><button class="btn-full bf-mint" style="padding:9px 14px;font-size:12.5px" onclick="openM('m-konsultasi')">Hubungi →</button></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== RESEP ===== -->
      <div id="pg-resep" class="pg">
        <div style="padding:24px 28px">
          <div class="pg-head" style="margin-bottom:20px">
            <h2 class="pg-title">Resep Saya</h2>
          </div>
          <!-- Upload zone + form -->
          <div class="up-layout" style="margin-bottom:24px">
            <div>
              <div class="card-box" style="margin-bottom:16px">
                <h3>Upload Resep Baru</h3>
                <div class="up-zone" onclick="document.getElementById('fi2').click()" style="min-height:160px;padding:28px">
                  <div class="up-zone-icon" style="font-size:36px">📋</div>
                  <h3 style="font-size:14px">Klik atau seret file resep ke sini</h3>
                  <p style="font-size:12px">Upload foto atau file resep dokter Anda</p>
                  <div class="ftype-row">
                    <span class="ftype">JPG</span><span class="ftype">PNG</span><span class="ftype">PDF</span>
                  </div>
                  <input type="file" id="fi2" style="display:none" accept=".jpg,.png,.pdf" onchange="onFile2(this)">
                </div>
                <div id="fi2-preview" style="display:none;margin-top:10px">
                  <div style="background:#f9fafb;border-radius:10px;padding:12px;border:1px solid var(--border);display:flex;align-items:center;gap:10px">
                    <span style="font-size:22px">📎</span>
                    <div style="flex:1"><div style="font-size:13px;font-weight:500" id="fi2-name"></div><div style="font-size:11px;color:var(--muted)" id="fi2-size"></div></div>
                    <span class="sp sp-wait">⏳ Menunggu</span>
                  </div>
                </div>
              </div>
              <div class="card-box">
                <h3>Informasi Resep</h3>
                <div class="fg"><label>Nama Dokter</label><input type="text" placeholder="dr. Siti Rahayu"></div>
                <div class="fg"><label>Nomor SIP Dokter</label><input type="text" placeholder="SIP-2024-XXXXXX"></div>
                <div class="fg"><label>Rumah Sakit / Klinik</label><input type="text" placeholder="RS Cipto Mangunkusumo"></div>
                <div class="fg"><label>Catatan Apoteker</label><textarea style="width:100%;padding:10px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;resize:none;outline:none;font-family:'Inter',sans-serif;transition:.2s" rows="2" placeholder="Catatan khusus..." onfocus="this.style.borderColor='var(--mint)'" onblur="this.style.borderColor='var(--border)'"></textarea></div>
                <button class="btn-full bf-green" onclick="submitResep2()">✅ Kirimkan Sekarang</button>
              </div>
            </div>
            <div>
              <!-- Daftar Resep yang diupload -->
              <div class="card-box" style="margin-bottom:14px">
                <h3>Daftar Resep Diupload</h3>
                <div style="display:flex;flex-direction:column;gap:8px">
                  <div style="background:var(--bg);border-radius:10px;padding:14px;display:flex;align-items:flex-start;gap:12px">
                    <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">📄</div>
                    <div style="flex:1">
                      <div style="font-size:13.5px;font-weight:600;color:var(--text)">Resep-Amoxicillin.jpg</div>
                      <div style="font-size:11.5px;color:var(--muted);margin-top:2px">dr. Budi Wijaya · RS Cipto · 10 Jun 2025</div>
                      <div style="margin-top:6px"><span class="sp sp-ok">✅ Disetujui</span></div>
                    </div>
                    <button style="background:none;border:none;color:var(--mint);font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer" onclick="lihatDetailResep('Resep-Amoxicillin.jpg','dr. Budi Wijaya','RS Cipto Mangunkusumo','10 Jun 2025','Amoxicillin 500mg','3x sehari sesudah makan selama 5 hari','Disetujui','SIP-2024-001234')">Lihat Detail</button>
                  </div>
                  <div style="background:var(--bg);border-radius:10px;padding:14px;display:flex;align-items:flex-start;gap:12px">
                    <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#fef9c3,#fde68a);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">📄</div>
                    <div style="flex:1">
                      <div style="font-size:13.5px;font-weight:600;color:var(--text)">Resep-Diazepam.pdf</div>
                      <div style="font-size:11.5px;color:var(--muted);margin-top:2px">dr. Siti Rahayu · RS Fatmawati · 2 Jun 2025</div>
                      <div style="margin-top:6px"><span class="sp sp-wait">⏳ Menunggu Verifikasi</span></div>
                    </div>
                    <button style="background:none;border:none;color:var(--mint);font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer" onclick="lihatDetailResep('Resep-Diazepam.pdf','dr. Siti Rahayu','RS Fatmawati','2 Jun 2025','Diazepam 5mg','1x sehari malam sebelum tidur','Menunggu Verifikasi','SIP-2024-005678')">Lihat Detail</button>
                  </div>
                  <div style="background:var(--bg);border-radius:10px;padding:14px;display:flex;align-items:flex-start;gap:12px">
                    <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">📄</div>
                    <div style="flex:1">
                      <div style="font-size:13.5px;font-weight:600;color:var(--text)">Resep-scan-blur.jpg</div>
                      <div style="font-size:11.5px;color:var(--muted);margin-top:2px">dr. — · — · 28 Mei 2025</div>
                      <div style="margin-top:6px"><span class="sp sp-rej">❌ Ditolak — Dokumen tidak jelas</span></div>
                    </div>
                    <button style="background:none;border:none;color:var(--muted);font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer">Upload Ulang</button>
                  </div>
                </div>
              </div>
              <!-- Resep Aktif -->
              <div class="card-box">
                <h3>Resep Aktif</h3>
                <div style="display:flex;flex-direction:column;gap:8px">
                  <div style="border:1.5px solid #dcfce7;background:#f0fdf4;border-radius:10px;padding:14px">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
                      <div style="font-size:14px;font-weight:600;color:var(--navy)">Amoxicillin 500mg <span style="background:#FEE2E2;color:#991B1B;padding:2px 8px;border-radius:6px;font-size:10px;font-weight:700">Obat Keras</span></div>
                      <span class="sp sp-ok" style="font-size:11px">Aktif</span>
                    </div>
                    <div style="font-size:12px;color:var(--muted)">3x sehari · 5 hari · Sisa: 2 hari</div>
                    <div style="margin-top:8px">
                      <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--muted);margin-bottom:4px"><span>Progress penggunaan</span><span>60%</span></div>
                      <div style="height:5px;background:#bbf7d0;border-radius:3px;overflow:hidden"><div style="width:60%;height:100%;background:#22c55e;border-radius:3px"></div></div>
                    </div>
                  </div>
                  <div style="border:1.5px solid #fef9c3;background:#fefce8;border-radius:10px;padding:14px">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
                      <div style="font-size:14px;font-weight:600;color:var(--navy)">Amlodipin 5mg <span style="background:#FEE2E2;color:#991B1B;padding:2px 8px;border-radius:6px;font-size:10px;font-weight:700">Obat Keras</span></div>
                      <span class="sp sp-wait" style="font-size:11px">Aktif</span>
                    </div>
                    <div style="font-size:12px;color:var(--muted)">1x sehari · Rutin · Sisa: 12 tablet</div>
                    <div style="margin-top:8px">
                      <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--muted);margin-bottom:4px"><span>Stok obat</span><span>40%</span></div>
                      <div style="height:5px;background:#fde68a;border-radius:3px;overflow:hidden"><div style="width:40%;height:100%;background:#f59e0b;border-radius:3px"></div></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Status Resep Aktif Tracker -->
          <div style="margin-top:24px">
            <div style="font-size:16px;font-weight:700;color:var(--navy);margin-bottom:14px;font-family:'Poppins',sans-serif">Status Resep Aktif</div>
            <div class="card-box">
              <!-- Order header -->
              <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
                <div>
                  <div style="font-size:16px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif">Status Resep Aktif</div>
                  <div style="font-size:12.5px;color:var(--muted);margin-top:2px">Order #MS-99210 – Amoxicillin 500mg</div>
                </div>
                <span style="background:#2196F3;color:var(--mint);padding:5px 16px;border-radius:20px;font-size:12px;font-weight:700;border:1.5px solid var(--mint)">In Progress</span>
              </div>
              <!-- Progress bar -->
              <div style="height:7px;background:#e5e7eb;border-radius:4px;margin-bottom:22px;overflow:hidden">
                <div style="width:52%;height:100%;background:var(--mint);border-radius:4px;transition:.4s"></div>
              </div>
              <!-- Steps -->
              <div style="display:flex;align-items:flex-start;gap:0">
                <!-- Diterima -->
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;position:relative">
                  <div style="width:36px;height:36px;border-radius:50%;background:#dcfce7;border:2.5px solid #22c55e;display:flex;align-items:center;justify-content:center;font-size:16px;color:#16a34a;font-weight:700;z-index:1">✓</div>
                  <div style="font-size:11.5px;font-weight:600;color:#16a34a;text-align:center">Diterima</div>
                  <div style="position:absolute;top:18px;left:50%;width:100%;height:2px;background:#22c55e;z-index:0"></div>
                </div>
                <!-- Diverifikasi -->
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;position:relative">
                  <div style="width:36px;height:36px;border-radius:50%;background:#dcfce7;border:2.5px solid #22c55e;display:flex;align-items:center;justify-content:center;font-size:16px;color:#16a34a;font-weight:700;z-index:1">✓</div>
                  <div style="font-size:11.5px;font-weight:600;color:#16a34a;text-align:center">Diverifikasi</div>
                  <div style="position:absolute;top:18px;left:0;width:100%;height:2px;background:linear-gradient(90deg,#22c55e 50%,#e5e7eb 50%);z-index:0"></div>
                </div>
                <!-- Disiapkan (active) -->
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;position:relative">
                  <div style="width:36px;height:36px;border-radius:50%;background:#fff;border:2.5px solid var(--mint);display:flex;align-items:center;justify-content:center;font-size:16px;z-index:1">⏳</div>
                  <div style="font-size:11.5px;font-weight:700;color:var(--mint);text-align:center">Disiapkan</div>
                  <div style="position:absolute;top:18px;left:0;width:100%;height:2px;background:#e5e7eb;z-index:0"></div>
                </div>
                <!-- Siap diambil -->
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;position:relative">
                  <div style="width:36px;height:36px;border-radius:50%;background:#f3f4f6;border:2px solid #d1d5db;display:flex;align-items:center;justify-content:center;font-size:16px;z-index:1">📦</div>
                  <div style="font-size:11.5px;font-weight:500;color:var(--muted);text-align:center">Siap diambil</div>
                  <div style="position:absolute;top:18px;left:0;width:100%;height:2px;background:#e5e7eb;z-index:0"></div>
                </div>
                <!-- Selesai -->
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;flex:1;position:relative">
                  <div style="width:36px;height:36px;border-radius:50%;background:#f3f4f6;border:2px solid #d1d5db;display:flex;align-items:center;justify-content:center;font-size:16px;z-index:1">☑️</div>
                  <div style="font-size:11.5px;font-weight:500;color:var(--muted);text-align:center">Selesai</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== PROFILE ===== -->
      <div id="pg-profile" class="pg">
        <div style="padding:24px 28px">
          <div class="pg-head" style="margin-bottom:20px">
            <h2 class="pg-title">Profil Saya</h2>
          </div>
          <div class="profile-layout">
            <div>
              <div class="profile-card">
                <div class="pf-av" id="pf-av">BS</div>
                <div class="pf-name" id="pf-name">Budi Santoso</div>
                <div class="pf-meta" id="pf-email">budi@email.com</div>
                <div class="pf-meta">📍 Jakarta Selatan</div>
                <button class="pf-edit">✏️ Edit Profil</button>
              </div>
              <div class="info-card" style="margin-top:14px">
                <div class="ic-title">Resep Aktif</div>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                  <div style="width:8px;height:8px;border-radius:50%;background:var(--mint)"></div>
                  <div style="flex:1">
                    <div style="font-size:13.5px;font-weight:500">Amlodipin 5mg <span class="keras-tag">Obat Keras</span></div>
                    <div style="font-size:11.5px;color:var(--muted)">Obat beri setiap terkait riwayat</div>
                  </div>
                  <span class="sp sp-ok" style="font-size:11px">Aktif</span>
                </div>
                <div style="display:flex;align-items:center;gap:10px">
                  <div style="width:8px;height:8px;border-radius:50%;background:var(--yellow)"></div>
                  <div style="flex:1">
                    <div style="font-size:13.5px;font-weight:500">Metformin 500mg</div>
                    <div style="font-size:11.5px;color:var(--muted)">Dua kali sehari</div>
                  </div>
                  <span class="sp sp-wait" style="font-size:11px">Bukan Terbatas</span>
                </div>
              </div>
            </div>
            <div>
              <div class="info-card">
                <div class="ic-title">Kunjungan Terakhir</div>
                <div style="background:var(--bg);border-radius:10px;padding:14px;margin-bottom:10px">
                  <div style="font-size:15px;font-weight:700;color:var(--navy);font-family:'Poppins',sans-serif">12 Okt 2024</div>
                  <div style="font-size:12px;color:var(--muted);margin-top:3px">Dr. Budi Wijaya Spesialis Jantung</div>
                </div>
                <div style="background:#DCFCE7;border-radius:10px;padding:14px">
                  <div style="font-size:12.5px;font-weight:700;color:#166534;margin-bottom:4px">● Status Pesanan</div>
                  <div style="font-size:13.5px;font-weight:600;color:#166534">Siap Diambil</div>
                  <div style="height:5px;background:#bbf7d0;border-radius:3px;margin-top:8px;overflow:hidden"><div style="width:75%;height:100%;background:#22c55e;border-radius:3px"></div></div>
                </div>
              </div>

              <div class="info-card">
                <div class="ic-title">Informasi Akun</div>
                <div class="ic-row"><span class="ic-lbl">Nama Lengkap</span><span class="ic-val" id="ic-nama">Budi Santoso</span></div>
                <div class="ic-row"><span class="ic-lbl">Email</span><span class="ic-val" id="ic-email">budi@email.com</span></div>
                <div class="ic-row"><span class="ic-lbl">Nomor Telepon</span><span class="ic-val">08123456789</span></div>
                <div class="ic-row"><span class="ic-lbl">Jenis Kelamin</span><span class="ic-val">Laki-laki</span></div>
                <div class="ic-row"><span class="ic-lbl">Alamat</span><span class="ic-val">Jl. Kebayoran Baru No.12, Jakarta Selatan</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== CART ===== -->
      <div id="pg-cart" class="pg">
        <div style="padding:24px 28px">
          <div class="pg-head" style="margin-bottom:20px">
            <h2 class="pg-title">Keranjang Belanja</h2>
          </div>
          <div class="cart-layout">
            <div class="cart-section">
              <div id="cart-list"></div>
              <button class="continue-shop" onclick="showPg('dashboard')">← Lanjut Belanja Obat Lainnya</button>
            </div>
            <div class="summary-box-cart">
              <div class="sb-title">Ringkasan Pesanan</div>
              <div class="sb-row"><span>Subtotal</span><span id="sb-subtotal">Rp 9.000</span></div>
              <div class="sb-row"><span>Biaya Pengiriman</span><span style="color:var(--mint);font-weight:600">Gratis</span></div>
              <div class="sb-row total"><span>Total Tagihan</span><span id="sb-total" style="color:var(--mint)">Rp 9.000</span></div>
              <div style="font-size:13px;font-weight:500;color:var(--text);margin:14px 0 6px">Catatan Pesanan</div>
              <textarea class="notes-ta" rows="3" placeholder="Contoh: Harap bungkus dalam plastik hitam..."></textarea>
              <button class="lanjut-btn" onclick="openPayment()">Lanjut ke Pembayaran →</button>
              <p class="rx-note">⚠️ Pastikan Anda sudah memiliki resep untuk obat-obatan yang memerlukan resep dokter.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== RECEIPT ===== -->
      <div id="pg-receipt" class="pg">
        <div style="padding:24px 28px">
          <div class="receipt-wrap">
            <div class="receipt-card">
              <div class="rc-header">
                <div class="rc-check">✅</div>
                <h1>Pembayaran Berhasil!</h1>
                <p>Terima kasih! Pesanan Anda sedang diproses</p>
              </div>
              <div class="rc-body">
                <div class="rc-sec-title">Detail Transaksi</div>
                <div class="rc-row"><span class="rc-lbl">Nomor Transaksi</span><span class="rc-val" style="font-family:monospace">#TRX-2024-08271</span></div>
                <div class="rc-row"><span class="rc-lbl">Nama Pelanggan</span><span class="rc-val" id="rc-nama">Budi Santoso</span></div>
                <div class="rc-row"><span class="rc-lbl">Tanggal</span><span class="rc-val" id="rc-date"></span></div>
                <div class="rc-row"><span class="rc-lbl">Metode Pembayaran</span><span class="rc-val" id="rc-method">QRIS</span></div>
                <div style="margin:14px 0 10px"><div class="rc-sec-title">Daftar Produk</div></div>
                <div id="rc-items"></div>
                <div style="margin-top:12px;border-top:1.5px solid var(--border);padding-top:12px">
                  <div class="rc-row"><span class="rc-lbl">Subtotal</span><span class="rc-val" id="rc-subtotal">Rp 0</span></div>
                  <div class="rc-row"><span class="rc-lbl">Biaya Pengiriman</span><span class="rc-val" style="color:var(--mint)">Gratis</span></div>
                  <div class="rc-row" style="border-bottom:none"><span class="rc-lbl" style="font-weight:700;color:var(--text)">Total</span><span class="rc-total-val" id="rc-total">Rp 0</span></div>
                </div>
              </div>
              <div class="rc-actions">
                <button class="btn-dl" onclick="showToast('Mengunduh PDF...','success')">⬇ Download PDF</button>
                <button class="btn-prt" onclick="window.print()">🖨 Cetak Struk</button>
              </div>
              <button class="btn-back-d" onclick="showPg('dashboard')">← Kembali ke Dashboard</button>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- FOOTER -->
  <footer class="app-footer">
    <span class="fl">Medisync</span>
    <span>© 2024 Medisync Digital Pharmacy. Professional Care, Delivered.</span>
    <span>
      <a>Contact Us: (021) 555-0123</a>
      <a>Hours: Mon-Sun 08:00 – 22:00</a>
      <a>Terms of Service</a>
      <a>Privacy Policy</a>
    </span>
  </footer>
</div>

<!-- TOAST -->
<div class="toast" id="toast">
  <span id="toast-ic"></span>
  <span id="toast-msg"></span>
</div>

<script>
// ===========================
// API HELPER
// ===========================
const API = '/api';

function getToken() { return localStorage.getItem('customer_token'); }
function setToken(t) { localStorage.setItem('customer_token', t); }
function clearToken() { localStorage.removeItem('customer_token'); localStorage.removeItem('customer_data'); }

async function api(path, options = {}) {
  const headers = Object.assign({ 'Accept': 'application/json' }, options.headers || {});
  const token = getToken();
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

// ===========================
// STATE
// ===========================
const S = {
  user: null,
  activePay: 'QRIS',
  cart: [],          // hasil normalisasi dari /api/keranjang
  products: [],       // hasil normalisasi dari /api/obat
  kategoris: [],
  activeCat: 'semua',
  searchQ: '',
  currentPage: 'dashboard',
  lastCheckout: null,
};

// ===========================
// NAVIGATION
// ===========================
function showPg(name) {
  document.querySelectorAll('.pg').forEach(p => p.classList.remove('act'));
  const pg = document.getElementById('pg-' + name);
  if (pg) { pg.classList.add('act'); window.scrollTo(0,0); }
  S.currentPage = name;
  if (name === 'cart') renderCart();
  if (name === 'dashboard') { renderProds(); updateKatalogTitle(); }
  if (name === 'edukasi') loadEdukasi();
  if (name === 'resep') loadResep();
  if (name === 'profile') loadProfile();
  const sidebar = document.getElementById('main-sidebar');
  const katalogPanel = document.getElementById('sidebar-katalog');
  if (sidebar && katalogPanel) {
    if (name === 'dashboard') { sidebar.style.display = ''; katalogPanel.style.display = ''; }
    else { sidebar.style.display = 'none'; }
  }
  document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('act'));
  const sb = document.getElementById('sb-' + (name==='upload'?'resep':name));
  if (sb) sb.classList.add('act');
  const navMap = { dashboard:'nav-katalog', resep:'nav-resep', edukasi:'nav-edukasi', konsultasi:'nav-konsultasi', profile:'nav-profil' };
  document.querySelectorAll('.tn-link').forEach(b => b.classList.remove('act'));
  const navEl = document.getElementById(navMap[name]);
  if (navEl) navEl.classList.add('act');
}
function setSB(el) { document.querySelectorAll('.sb-item').forEach(b => b.classList.remove('act')); el.classList.add('act'); }
function setNav(el) { document.querySelectorAll('.tn-link').forEach(b => b.classList.remove('act')); el.classList.add('act'); }

// ===========================
// MODALS
// ===========================
function openM(id) { document.getElementById(id).classList.add('open'); }
function closeM(id) { document.getElementById(id).classList.remove('open'); }
function switchM(a, b) { closeM(a); setTimeout(() => openM(b), 150); }
document.querySelectorAll('.modal-ov').forEach(m => {
  m.addEventListener('click', e => { if(e.target === m) closeM(m.id); });
});

// ===========================
// AUTH
// ===========================
async function doLogin() {
  const email = document.getElementById('l-email').value.trim();
  const pass = document.getElementById('l-pass').value;
  if (!email || !pass) { showToast('Mohon isi semua field', 'error'); return; }
  try {
    const data = await api('/customer/login', {
      method: 'POST',
      body: JSON.stringify({ email, password: pass }),
    });
    setToken(data.token);
    S.user = data.customer;
    localStorage.setItem('customer_data', JSON.stringify(S.user));
    applyUserToUI();
    closeM('m-login');
    document.getElementById('landing').style.display = 'none';
    document.getElementById('app').style.display = 'flex';
    await Promise.all([loadKategoris(), loadProducts(), loadCart()]);
    renderHomeProds();
    updateKatalogTitle();
    showToast('Selamat datang, ' + S.user.nama_customer + '!', 'success');
  } catch (e) {
    showToast(e.message || 'Login gagal', 'error');
  }
}

async function doRegister() {
  const nama = document.getElementById('r-nama').value.trim();
  const email = document.getElementById('r-email').value.trim();
  const wa = document.getElementById('r-wa').value.trim();
  const dob = document.getElementById('r-dob').value;
  const genderRaw = document.getElementById('r-gender').value;
  const gender = genderRaw === 'Laki-laki' ? 'laki-laki' : (genderRaw === 'Perempuan' ? 'perempuan' : null);
  const p1 = document.getElementById('r-pass').value;
  const p2 = document.getElementById('r-pass2').value;
  if (!nama || !email || !p1) { showToast('Mohon isi nama, email, dan password', 'error'); return; }
  if (p1 !== p2) { showToast('Password tidak cocok', 'error'); return; }
  try {
    await api('/customer/register', {
      method: 'POST',
      body: JSON.stringify({
        nama_customer: nama, email, password: p1,
        no_hp: wa || null, tanggal_lahir: dob || null, jenis_kelamin: gender,
      }),
    });
    showToast('Pendaftaran berhasil! Silakan masuk 🎉', 'success');
    switchM('m-register', 'm-login');
  } catch (e) {
    showToast(e.message || 'Registrasi gagal', 'error');
  }
}

async function doLogout() {
  try { await api('/customer/logout', { method: 'POST' }); } catch (e) { /* ignore */ }
  clearToken();
  S.user = null;
  S.cart = [];
  document.getElementById('app').style.display = 'none';
  document.getElementById('landing').style.display = '';
  showToast('Berhasil keluar. Sampai jumpa!');
}

function applyUserToUI() {
  if (!S.user) return;
  const setEl = (id, val) => { const el = document.getElementById(id); if(el) el.textContent = val; };
  setEl('user-name', S.user.nama_customer);
  setEl('katalog-user-name', S.user.nama_customer);
  const initials = (S.user.nama_customer || '?').split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();
  setEl('pf-av', initials);
  setEl('pf-name', S.user.nama_customer);
  setEl('pf-email', S.user.email);
  setEl('rc-nama', S.user.nama_customer);
  setEl('ic-nama', S.user.nama_customer);
  setEl('ic-email', S.user.email);
  setEl('katalog-user-phone', S.user.no_hp || '-');
}

function togglePw(id, btn) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
  btn.textContent = el.type === 'password' ? '👁' : '🙈';
}

// ===========================
// KATEGORI
// ===========================
async function loadKategoris() {
  try {
    S.kategoris = await api('/kategori');
    const grid = document.getElementById('cat-grid');
    if (!grid) return;
    grid.querySelectorAll('.sb-cat-item[data-dynamic]').forEach(el => el.remove());
    S.kategoris.forEach(k => {
      const label = document.createElement('label');
      label.className = 'sb-cat-item';
      label.setAttribute('data-dynamic', '1');
      label.onclick = function(){ filterCatChk(k.id_kategori, this); };
      label.innerHTML = `<span class="sb-cat-chk" id="chk-${k.id_kategori}"></span><span class="sb-cat-lbl">${k.nama_kategori}</span>`;
      grid.appendChild(label);
    });
  } catch (e) { /* silent - kategori tidak wajib untuk browsing */ }
}

// ===========================
// PRODUCTS
// ===========================
function mapObat(o) {
  const kategoriName = o.kategori ? o.kategori.nama_kategori : '';
  return {
    id: o.id_obat,
    name: o.nama_obat,
    desc: o.deskripsi || '',
    price: Number(o.harga) || 0,
    img: o.foto_url || '',
    type: o.id_kategori,
    typeName: kategoriName,
    keras: o.perlu_resep === 'ya',
    stok: o.stok,
  };
}

async function loadProducts(search = '') {
  try {
    const q = search ? ('?search=' + encodeURIComponent(search) + '&per_page=100') : '?per_page=100';
    const data = await api('/obat' + q);
    S.products = (data.data || []).map(mapObat);
    renderProds();
    updateKatalogTitle();
  } catch (e) {
    showToast('Gagal memuat produk: ' + e.message, 'error');
  }
}

function renderProds() {
  const grid = document.getElementById('prod-grid');
  if (!grid) return;
  const filtered = getFiltered();
  if (!filtered.length) {
    grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px;color:var(--muted)"><svg width="44" height="44" viewBox="0 0 44 44" fill="none" style="margin-bottom:10px;display:block;margin-inline:auto"><circle cx="20" cy="20" r="13" stroke="#d1d5db" stroke-width="2.5"/><path d="M31 31l6 6" stroke="#d1d5db" stroke-width="2.5" stroke-linecap="round"/></svg><div style="font-size:15px">Produk tidak ditemukan</div></div>`;
    return;
  }
  grid.innerHTML = filtered.map(p => `
    <div class="prod-card">
      <div class="pc-img">
        <img src="${p.img}" alt="${p.name}" style="width:100%;height:100%;object-fit:cover;border-radius:0" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <span class="pc-img-fallback" style="display:${p.img?'none':'flex'};position:absolute;inset:0;align-items:center;justify-content:center;background:#f3f4f6;flex-direction:column;gap:6px">
          <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="8" y="16" width="24" height="16" rx="3" fill="#d1d5db"/><rect x="14" y="10" width="12" height="8" rx="2" fill="#9ca3af"/><rect x="17" y="21" width="6" height="2" rx="1" fill="#fff"/><rect x="19" y="19" width="2" height="6" rx="1" fill="#fff"/></svg>
          <span style="font-size:10px;color:#9ca3af;font-weight:500">${p.name.split(' ')[0]}</span>
        </span>
        ${p.keras ? `<span class="pc-badge pb-keras" style="z-index:2;font-size:11px;font-weight:800;letter-spacing:.3px">Rx</span>` : ''}
      </div>
      <div class="pc-body">
        <div class="pc-name">${p.name}</div>
        <div class="pc-desc">${p.desc}</div>
        <div class="pc-price">Rp ${p.price.toLocaleString('id-ID')}</div>
        <button class="pc-btn ${p.keras?'pc-btn-rx':'pc-btn-add'}" ${p.stok<=0?'disabled style="opacity:.5;cursor:not-allowed"':''} onclick="${p.keras ? `openM('m-warning')` : `addCart('${p.id}')`}">
          ${p.stok<=0 ? 'Stok Habis' : (p.keras ? '🔒 Butuh Resep' : '+ Tambah ke Keranjang')}
        </button>
      </div>
    </div>
  `).join('');
}
function filterCat(cat, el) {
  S.activeCat = cat;
  document.querySelectorAll('.ct').forEach(t => t.classList.remove('act'));
  if(el) el.classList.add('act');
  renderProds();
}
function filterCatChk(cat, el) {
  S.activeCat = cat;
  document.querySelectorAll('.sb-cat-chk').forEach(t => t.classList.remove('act'));
  const chk = el.querySelector ? el.querySelector('.sb-cat-chk') : el.previousElementSibling;
  if (chk) chk.classList.add('act');
  updateKatalogTitle();
  renderProds();
}
function resetFilters() {
  S.activeCat = 'semua';
  S.searchQ = '';
  document.querySelectorAll('.sb-cat-chk').forEach(t => t.classList.remove('act'));
  const el = document.getElementById('chk-semua');
  if(el) el.classList.add('act');
  const si = document.querySelector('.tn-search input');
  if(si) si.value = '';
  updateKatalogTitle();
  renderProds();
}
function updateKatalogTitle() {
  const el = document.getElementById('katalog-title');
  if(el) {
    const filtered = getFiltered();
    const cat = S.kategoris.find(k => k.id_kategori === S.activeCat);
    const label = S.activeCat === 'semua' ? 'Semua Obat' : (cat ? cat.nama_kategori : 'Obat');
    el.innerHTML = label + ` <span style="font-size:14px;font-weight:500;color:var(--muted)">(${filtered.length} produk)</span>`;
  }
}
function getFiltered() {
  return S.products.filter(p => {
    const catOk = S.activeCat === 'semua' || p.type === S.activeCat;
    const q = (S.searchQ||'').toLowerCase();
    const srchOk = !q || p.name.toLowerCase().includes(q) || p.desc.toLowerCase().includes(q);
    return catOk && srchOk;
  });
}
let searchDebounce;
function searchProds(q) {
  S.searchQ = q;
  updateKatalogTitle();
  renderProds();
  clearTimeout(searchDebounce);
  searchDebounce = setTimeout(() => loadProducts(q), 350);
}

// ===========================
// CART (disinkronkan dengan /api/keranjang)
// ===========================
async function loadCart() {
  if (!getToken()) return;
  try {
    const data = await api('/keranjang');
    S.cart = (data.items || []).map(i => ({
      id_keranjang: i.id_keranjang,
      id: i.id_obat,
      name: i.obat ? i.obat.nama_obat : i.id_obat,
      price: Number(i.obat ? i.obat.harga : 0),
      qty: i.qty,
      emoji: '💊',
    }));
    updateCartBadge();
    if (S.currentPage === 'cart') renderCart();
  } catch (e) { /* silent */ }
}

async function addCart(id) {
  if (!getToken()) { openM('m-login'); return; }
  try {
    const data = await api('/keranjang', {
      method: 'POST',
      body: JSON.stringify({ id_obat: id, qty: 1 }),
    });
    await loadCart();
    showToast((data.item?.obat?.nama_obat || 'Obat') + ' ditambahkan ke keranjang 🛒', 'success');
  } catch (e) {
    showToast(e.message || 'Gagal menambah ke keranjang', 'error');
  }
}
function updateCartBadge() {
  const total = S.cart.reduce((s,i) => s+i.qty, 0);
  const b = document.getElementById('cart-badge');
  if (b) b.textContent = total;
}
function renderCart() {
  const el = document.getElementById('cart-list');
  if (!el) return;
  if (!S.cart.length) {
    el.innerHTML = `<div style="text-align:center;padding:48px;color:var(--muted)"><div style="font-size:44px;margin-bottom:10px">🛒</div><div>Keranjang masih kosong</div></div>`;
    updateSummary();
    return;
  }
  el.innerHTML = S.cart.map((item) => `
    <div class="cart-item">
      <div class="ci-img">${item.emoji}</div>
      <div class="ci-info">
        <div class="ci-name">${item.name}</div>
        <div class="ci-price">Rp ${item.price.toLocaleString('id-ID')}</div>
        <div class="qty-ctrl" style="margin-top:8px">
          <button class="qb" onclick="chgQty('${item.id_keranjang}',${item.qty},-1)">−</button>
          <div class="qn">${item.qty}</div>
          <button class="qb" onclick="chgQty('${item.id_keranjang}',${item.qty},1)">+</button>
        </div>
      </div>
      <div class="ci-right">
        <button class="del-btn" onclick="rmItem('${item.id_keranjang}')">🗑</button>
        <div class="ci-total">Rp ${(item.price*item.qty).toLocaleString('id-ID')}</div>
      </div>
    </div>
  `).join('');
  updateSummary();
}
async function chgQty(idKeranjang, currentQty, d) {
  const newQty = currentQty + d;
  try {
    if (newQty < 1) {
      await api('/keranjang/' + idKeranjang, { method: 'DELETE' });
    } else {
      await api('/keranjang/' + idKeranjang, { method: 'PUT', body: JSON.stringify({ qty: newQty }) });
    }
    await loadCart();
    renderCart();
  } catch (e) { showToast(e.message || 'Gagal update keranjang', 'error'); }
}
async function rmItem(idKeranjang) {
  try {
    await api('/keranjang/' + idKeranjang, { method: 'DELETE' });
    await loadCart();
    renderCart();
  } catch (e) { showToast(e.message || 'Gagal menghapus item', 'error'); }
}
function updateSummary() {
  const sub = S.cart.reduce((s,i) => s + i.price*i.qty, 0);
  const el1 = document.getElementById('sb-subtotal');
  const el2 = document.getElementById('sb-total');
  if (el1) el1.textContent = 'Rp ' + sub.toLocaleString('id-ID');
  if (el2) el2.textContent = 'Rp ' + sub.toLocaleString('id-ID');
}

// ===========================
// PAYMENT / CHECKOUT
// ===========================
function openPayment() {
  if (!S.cart.length) { showToast('Keranjang masih kosong', 'error'); return; }
  const sub = S.cart.reduce((s,i) => s + i.price*i.qty, 0);
  const el = document.getElementById('pay-items');
  const tv = document.getElementById('pay-total-val');
  if (el) {
    el.innerHTML = S.cart.map(i => `
      <div class="ilp-item">
        <span>${i.name} × ${i.qty}</span>
        <span style="font-weight:600">Rp ${(i.price*i.qty).toLocaleString('id-ID')}</span>
      </div>
    `).join('');
  }
  const tax = sub * 0.1;
  if (tv) tv.textContent = 'Rp ' + Math.round(sub + tax).toLocaleString('id-ID');
  openM('m-payment');
}
function selPay(el) {
  document.querySelectorAll('.pm').forEach(p => p.classList.remove('sel'));
  el.classList.add('sel');
  S.activePay = el.querySelector('.pm-name').textContent;
}
function mapPaymentMethod(label) {
  const m = { 'QRIS':'qris', 'Transfer Bank':'debit', 'Virtual Account':'debit', 'E-Wallet':'e-wallet' };
  return m[label] || 'tunai';
}
async function doPayment() {
  try {
    const data = await api('/transaksi/checkout', {
      method: 'POST',
      body: JSON.stringify({ metode_pembayaran: mapPaymentMethod(S.activePay) }),
    });
    S.lastCheckout = data;
    document.getElementById('rc-date').textContent = new Date().toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'});
    document.getElementById('rc-method').textContent = S.activePay;
    document.getElementById('rc-subtotal').textContent = 'Rp ' + Math.round(data.subtotal).toLocaleString('id-ID');
    document.getElementById('rc-total').textContent = 'Rp ' + Math.round(data.total).toLocaleString('id-ID');
    document.getElementById('rc-nama').textContent = S.user.nama_customer;
    const ri = document.getElementById('rc-items');
    if (ri) ri.innerHTML = (data.transaksi.details || []).map(d => `
      <div class="rc-row">
        <span class="rc-lbl">${d.obat ? d.obat.nama_obat : d.id_obat} × ${d.qty}</span>
        <span class="rc-val">Rp ${Number(d.subtotal).toLocaleString('id-ID')}</span>
      </div>
    `).join('');
    closeM('m-payment');
    S.cart = [];
    updateCartBadge();
    showPg('receipt');
    showToast('Pembayaran berhasil! 🎉', 'success');
  } catch (e) {
    closeM('m-payment');
    if (e.message && e.message.includes('resep')) {
      showToast(e.message + ' — silakan upload resep dulu', 'error');
      showPg('resep');
    } else {
      showToast(e.message || 'Checkout gagal', 'error');
    }
  }
}

// ===========================
// RESEP (UPLOAD & RIWAYAT)
// ===========================
let selectedFile2 = null;
function onFile(input) { onFile2(input); }
function onFile2(input) {
  if (input.files[0]) {
    selectedFile2 = input.files[0];
    document.getElementById('fi2-preview').style.display = 'block';
    document.getElementById('fi2-name').textContent = input.files[0].name;
    document.getElementById('fi2-size').textContent = (input.files[0].size/1024).toFixed(1) + ' KB';
    showToast('File berhasil dipilih!', 'success');
  }
}
async function submitResep() { return submitResep2(); }
async function submitResep2() {
  if (!getToken()) { openM('m-login'); return; }
  if (!selectedFile2) { showToast('Pilih file resep terlebih dahulu', 'error'); return; }
  const fd = new FormData();
  fd.append('foto_resep', selectedFile2);
  const dokterInputs = document.querySelectorAll('#pg-resep input[type="text"]');
  if (dokterInputs[0]) fd.append('nama_dokter', dokterInputs[0].value);
  if (dokterInputs[1]) fd.append('no_sip', dokterInputs[1].value);
  if (dokterInputs[2]) fd.append('nama_rs', dokterInputs[2].value);
  const catatanEl = document.querySelector('#pg-resep textarea');
  if (catatanEl) fd.append('catatan', catatanEl.value);
  try {
    await api('/resep', { method: 'POST', body: fd });
    showToast('Resep berhasil diupload dan sedang diverifikasi ✅', 'success');
    selectedFile2 = null;
    document.getElementById('fi2-preview').style.display = 'none';
    document.getElementById('fi2').value = '';
    loadResep();
  } catch (e) {
    showToast(e.message || 'Upload resep gagal', 'error');
  }
}
async function loadResep() {
  if (!getToken()) return;
  try {
    const list = await api('/resep');
    window.__reseps = list;
  } catch (e) { /* silent */ }
}
function lihatDetailResep(filename, dokter, rs, tanggal, obat, aturan, status, sip) {
  document.getElementById('dr-filename').textContent = filename;
  document.getElementById('dr-filename2').textContent = filename;
  document.getElementById('dr-dokter').textContent = dokter;
  document.getElementById('dr-sip').textContent = sip;
  document.getElementById('dr-rs').textContent = rs;
  document.getElementById('dr-tanggal').textContent = tanggal;
  document.getElementById('dr-obat').textContent = obat;
  document.getElementById('dr-aturan').textContent = aturan;
  const badge = document.getElementById('dr-status-badge');
  if (status === 'diterima' || status === 'Disetujui') {
    badge.className = 'sp sp-ok'; badge.textContent = '\u2705 Disetujui';
  } else if (status === 'pending' || status === 'Menunggu Verifikasi') {
    badge.className = 'sp sp-wait'; badge.textContent = '\u23F3 Menunggu Verifikasi';
  } else {
    badge.className = 'sp sp-rej'; badge.textContent = '\u274C Ditolak';
  }
  openM('m-detail-resep');
}

// ===========================
// EDUKASI
// ===========================
async function loadEdukasi() {
  const grid = document.querySelector('#pg-edukasi .edu-grid');
  if (!grid) return;
  try {
    const data = await api('/edukasi');
    const list = data.data || [];
    if (!list.length) return; // biarkan kartu contoh statis kalau belum ada data
    grid.innerHTML = list.map(a => `
      <div class="edu-card">
        <div class="edu-ic" style="background:#DBEAFE">${a.icon || '📰'}</div>
        <h3>${a.judul}</h3>
        <p>${(a.konten || '').slice(0, 140)}${(a.konten||'').length>140?'...':''}</p>
        <div class="edu-link">Selengkapnya...</div>
      </div>
    `).join('');
  } catch (e) { /* biarkan konten statis sebagai fallback */ }
}

// ===========================
// PROFILE
// ===========================
async function loadProfile() {
  if (!getToken()) return;
  try {
    const c = await api('/customer/profile');
    S.user = c;
    localStorage.setItem('customer_data', JSON.stringify(c));
    applyUserToUI();
    const rows = document.querySelectorAll('#pg-profile .ic-row .ic-val');
    // Nomor Telepon, Jenis Kelamin, Alamat mengikuti urutan markup Informasi Akun
    const infoCard = Array.from(document.querySelectorAll('#pg-profile .info-card')).find(c2 => c2.querySelector('.ic-title')?.textContent === 'Informasi Akun');
    if (infoCard) {
      const vals = infoCard.querySelectorAll('.ic-val');
      if (vals[2]) vals[2].textContent = c.no_hp || '-';
      if (vals[3]) vals[3].textContent = c.jenis_kelamin || '-';
      if (vals[4]) vals[4].textContent = c.alamat || '-';
    }
  } catch (e) { /* silent */ }
}

// ===========================
// NOTIF
// ===========================
function toggleND() { document.getElementById('nd').classList.toggle('open'); }
document.addEventListener('click', e => {
  if (!e.target.closest('.nd-wrap')) {
    const nd = document.getElementById('nd');
    if (nd) nd.classList.remove('open');
  }
});

// ===========================
// TOAST
// ===========================
let toastTm;
function showToast(msg, type='') {
  const t = document.getElementById('toast');
  const icons = { success:'✅', error:'❌', '':'ℹ️' };
  t.className = 'toast' + (type ? ' '+type : '');
  document.getElementById('toast-ic').textContent = icons[type]||'ℹ️';
  document.getElementById('toast-msg').textContent = msg;
  t.classList.add('show');
  clearTimeout(toastTm);
  toastTm = setTimeout(() => t.classList.remove('show'), 3200);
}

// ===========================
// HOME PAGE PRODUCTS (landing, sebelum login)
// ===========================
async function loadHomeProducts() {
  try {
    const data = await api('/obat?per_page=8');
    S.products = (data.data || []).map(mapObat);
    renderHomeProds();
  } catch (e) { /* silent */ }
}
function renderHomeProds() {
  const container = document.getElementById('home-prods');
  if (!container) return;
  const featured = S.products.slice(0, 8);
  container.innerHTML = featured.map(p => {
    return `<div class="prod-card">
      <div class="pc-img">
        <img src="${p.img}" style="width:100%;height:100%;object-fit:cover" onerror="this.parentElement.innerHTML='<span class=pc-img-inner>💊</span>'">
        <span class="pc-badge ${p.keras?'pb-keras':'pb-bebas'}">${p.keras?'Keras':'Bebas'}</span>
      </div>
      <div class="pc-body">
        <div class="pc-name">${p.name}</div>
        <div class="pc-desc">${p.desc}</div>
        <div class="pc-price">Rp ${p.price.toLocaleString('id-ID')}</div>
        <button class="${p.keras?'pc-btn pc-btn-rx':'pc-btn pc-btn-add'}" onclick="openM('m-login')">${p.keras?'🔒 Butuh Resep':'+ Tambah ke Keranjang'}</button>
      </div>
    </div>`;
  }).join('');
}
function scrollHomeProds(dir) { showToast('Masuk untuk melihat lebih banyak produk', ''); }
function showHomeSec(sec) { openM('m-login'); }

// ===========================
// INIT
// ===========================
window.onload = async () => {
  await loadHomeProducts();
  const token = getToken();
  const cached = localStorage.getItem('customer_data');
  if (token && cached) {
    S.user = JSON.parse(cached);
    applyUserToUI();
    document.getElementById('landing').style.display = 'none';
    document.getElementById('app').style.display = 'flex';
    await Promise.all([loadKategoris(), loadProducts(), loadCart()]);
    updateKatalogTitle();
  }
};
</script>
<!-- ========== MODAL DETAIL RESEP ========== -->
<div id="m-detail-resep" class="modal-ov">
  <div class="mc" style="max-width:480px">
    <button class="mc-close" onclick="closeM('m-detail-resep')">✕</button>
    <h2 style="margin-bottom:4px">Detail Resep</h2>
    <p class="mc-sub" id="dr-filename">Resep-Amoxicillin.jpg</p>

    <!-- File preview area -->
    <div style="background:linear-gradient(135deg,#eef2ff,#e0f7f4);border-radius:12px;height:140px;display:flex;flex-direction:column;align-items:center;justify-content:center;margin-bottom:18px;border:1.5px solid var(--border)">
      <div style="font-size:48px;margin-bottom:6px">📄</div>
      <div id="dr-filename2" style="font-size:12.5px;color:var(--muted);font-weight:500">Resep-Amoxicillin.jpg</div>
    </div>

    <!-- Detail rows -->
    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:18px">
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">Nama Dokter</span>
        <span style="font-size:13px;font-weight:600;color:var(--text)" id="dr-dokter">dr. Budi Wijaya</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">No. SIP Dokter</span>
        <span style="font-size:13px;font-weight:600;color:var(--text)" id="dr-sip">SIP-2024-001234</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">Rumah Sakit / Klinik</span>
        <span style="font-size:13px;font-weight:600;color:var(--text)" id="dr-rs">RS Cipto Mangunkusumo</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">Tanggal Upload</span>
        <span style="font-size:13px;font-weight:600;color:var(--text)" id="dr-tanggal">10 Jun 2025</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">Obat</span>
        <span style="font-size:13px;font-weight:600;color:var(--navy)" id="dr-obat">Amoxicillin 500mg</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">Aturan Pakai</span>
        <span style="font-size:12.5px;font-weight:600;color:var(--text);text-align:right;max-width:55%" id="dr-aturan">3x sehari sesudah makan</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--bg);border-radius:10px">
        <span style="font-size:12.5px;color:var(--muted);font-weight:500">Status</span>
        <span id="dr-status-badge"></span>
      </div>
    </div>

    <button class="btn-full bf-ghost" onclick="closeM('m-detail-resep')">Tutup</button>
  </div>
</div>

</body>
</html>