<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,700;9..144,800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--paper:#F3EEE3;--card:#FBF8F1;--ink:#1D2B22;--mut:#667262;--line:#D8D0BD;--green:#1F4D3A;--green-d:#163829;--green-l:#E4EDDF;--gold:#E3AE3F;--gold-l:#FBF0D3;--berry:#B5384A;--berry-l:#F8E3E6;--ok:#2F7D4F}
*{-webkit-font-smoothing:antialiased}
body{font-family:'DM Sans','Segoe UI',system-ui,sans-serif;color:var(--ink);font-size:1rem;line-height:1.55;background-color:var(--paper);background-image:radial-gradient(rgba(29,43,34,.05) 1px,transparent 1px);background-size:20px 20px}
h1,h2,h3,.serif{font-family:'Fraunces',Georgia,'Times New Roman',serif;font-weight:700;letter-spacing:-.01em}
a{color:var(--green);text-decoration:none;font-weight:600}a:hover{color:var(--green-d);text-decoration:underline}
.btn{border-radius:4px;font-weight:600;padding:.62rem 1.25rem;font-size:1rem}
.btn-sm{padding:.38rem .8rem;font-size:.9rem}
.btn:hover{text-decoration:none}
.btn-primary{--bs-btn-color:#fff;--bs-btn-hover-color:#fff;--bs-btn-active-color:#fff;--bs-btn-bg:var(--green);--bs-btn-border-color:var(--green);--bs-btn-hover-bg:var(--green-d);--bs-btn-hover-border-color:var(--green-d);--bs-btn-active-bg:var(--green-d);--bs-btn-active-border-color:var(--green-d);--bs-btn-disabled-bg:#8aa597;--bs-btn-disabled-border-color:#8aa597}
.btn-outline-primary{--bs-btn-color:var(--green);--bs-btn-border-color:var(--green);--bs-btn-hover-bg:var(--green);--bs-btn-hover-border-color:var(--green);--bs-btn-hover-color:#fff;--bs-btn-active-bg:var(--green);--bs-btn-active-border-color:var(--green);--bs-btn-active-color:#fff}
.btn-outline-secondary{--bs-btn-color:#4a5548;--bs-btn-border-color:#b9b19c;--bs-btn-hover-bg:#e8e2d2;--bs-btn-hover-border-color:#b9b19c;--bs-btn-hover-color:var(--ink)}
.form-control,.form-select{background-color:#FFFDF8;border:1px solid #C9C0AA;border-radius:4px;padding:.65rem .85rem;font-size:1rem;color:var(--ink)}
.form-control:focus,.form-select:focus{background-color:#fff;border-color:var(--green);box-shadow:0 0 0 .22rem rgba(31,77,58,.15)}
.form-label{font-weight:600;margin-bottom:.35rem}.form-text{color:var(--mut)}
.form-check-input:checked{background-color:var(--green);border-color:var(--green)}
.pagination{--bs-pagination-color:var(--green);--bs-pagination-hover-color:var(--green-d);--bs-pagination-focus-color:var(--green-d);--bs-pagination-active-bg:var(--green);--bs-pagination-active-border-color:var(--green);--bs-pagination-bg:#FFFDF8;--bs-pagination-border-color:#C9C0AA;--bs-pagination-focus-box-shadow:none}

/* ---------- bilah atas ---------- */
.tb{background:var(--green);color:#F3EEE3;border-bottom:4px solid var(--gold)}
.tb-in{max-width:1120px;margin:0 auto;display:flex;align-items:center;gap:2.2rem;padding:0 1.5rem;height:66px}
.wm{font-family:'Fraunces',Georgia,serif;font-size:1.65rem;font-weight:800;color:#F3EEE3;letter-spacing:-.02em;white-space:nowrap}
.wm em{color:var(--gold);font-style:italic;font-weight:700;margin-left:.1rem}.wm:hover{color:#fff;text-decoration:none}
.tl{display:flex;gap:1.6rem;flex:1;overflow-x:auto;scrollbar-width:none}
.tl a{color:#BFD3C4;font-weight:600;padding:.45rem 0;border-bottom:3px solid transparent;white-space:nowrap}
.tl a:hover{color:#fff;text-decoration:none}.tl a.on{color:#fff;border-color:var(--gold)}
.tu{display:flex;align-items:center;gap:.9rem;white-space:nowrap}
.tu span{color:#BFD3C4;font-size:.92rem}
.btn-out{border:1px solid rgba(243,238,227,.5);background:transparent;color:#F3EEE3;border-radius:4px;padding:.34rem .85rem;font-weight:600;font-size:.9rem}
.btn-out:hover{background:#F3EEE3;color:var(--green)}
@media(max-width:820px){.tb-in{gap:1rem;padding:0 1rem}.tu span{display:none}.wm{font-size:1.35rem}}

/* ---------- kepala halaman ---------- */
.wrap{max-width:1120px;margin:0 auto;padding:0 1.5rem 3.5rem}
.ph{max-width:1120px;margin:0 auto;padding:2rem 1.5rem 0}
.ph-in{border-bottom:3px double #B9B19C;padding-bottom:1.1rem;margin-bottom:1.6rem}
.kick{font-size:.78rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#9a6f10}
.ph h1{font-size:2.5rem;line-height:1.1;margin:.2rem 0 .35rem}
.ph p{margin:0;color:var(--mut);font-size:1.05rem}
@media(max-width:600px){.ph h1{font-size:1.9rem}}

/* ---------- komponen ---------- */
.card2{background:var(--card);border:1px solid var(--line);border-radius:6px}
.card2-h{padding:1rem 1.25rem;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:.7rem;flex-wrap:wrap}
.card2-h h3{font-size:1.2rem;margin:0}
.card2-b{padding:1.25rem}
.alert{border-radius:6px;border-width:1px}
.alert-success{background:var(--green-l);border-color:#b7cdb5;color:var(--green-d)}
.alert-danger{background:var(--berry-l);border-color:#e7b9c0;color:#7d2230}
.tbl{margin:0;font-size:.98rem;--bs-table-bg:transparent;--bs-table-hover-bg:#F4EFE0}
.tbl th{font-size:.74rem;letter-spacing:.1em;text-transform:uppercase;color:var(--green);font-weight:700;border-bottom:2px solid var(--green);padding:.8rem 1rem;white-space:nowrap;background:transparent}
.tbl td{padding:.9rem 1rem;vertical-align:middle;border-color:#E3DCC9}
.pill{display:inline-block;padding:.22rem .7rem;border-radius:3px;font-size:.74rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase}
.pill-aktif{background:var(--green-l);color:var(--green)}
.pill-tidak-aktif{background:#E7E3D6;color:#5b6558}
.pill-berakhir{background:var(--berry-l);color:var(--berry)}
.pill-belum-mulai{background:var(--gold-l);color:#8a6100}
.empty{text-align:center;color:var(--mut);padding:2.5rem 1rem}.empty i{font-size:2.3rem;color:#C9C0AA;display:block;margin-bottom:.3rem}
.hint{font-size:.9rem;color:var(--mut)}
.thumb{width:46px;height:46px;border-radius:4px;display:grid;place-items:center;font-family:'Fraunces',serif;font-weight:700;color:#fff;flex:none}
img.thumb{object-fit:cover;background:#E7E3D6}
.prev{width:150px;height:150px;border-radius:4px;border:1px solid var(--line);object-fit:cover;background:#FFFDF8}
.chip-k{display:inline-flex;align-items:center;gap:.45rem;background:#FFFDF8;border:1px solid #C9C0AA;border-radius:99px;padding:.3rem .5rem .3rem .95rem;font-weight:600}
.chip-k button{border:0;background:transparent;color:var(--berry);padding:0;line-height:1;font-size:1.05rem}
.chip-k a{color:inherit;font-weight:600}.chip-k a:hover{text-decoration:none;color:var(--green)}
.chip-k form{display:inline;margin:0}.chip-k.semua{padding-right:.95rem}
.chip-k.on{background:var(--green);border-color:var(--green);color:#fff}.chip-k.on a,.chip-k.on .hint{color:#fff}
.chip-k.on button{color:#f5c6cd}

/* ---------- tiket promo ---------- */
.tk-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.1rem}
@media(max-width:900px){.tk-grid{grid-template-columns:1fr}}
.tk{display:flex;background:var(--card);border:1px solid var(--line);border-radius:6px;overflow:hidden;position:relative}
.tk-l{width:136px;flex:none;background:var(--green);color:#F3EEE3;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1rem .6rem;text-align:center;position:relative}
.tk-l .big{font-family:'Fraunces',Georgia,serif;font-size:2.15rem;font-weight:800;line-height:1;color:var(--gold)}
.tk-l small{opacity:.85;font-size:.68rem;letter-spacing:.2em;text-transform:uppercase;margin-top:.45rem}
.tk-l:after{content:"";position:absolute;right:-7px;top:0;bottom:0;width:14px;background:radial-gradient(circle at 7px 9px,#F3EEE3 6px,transparent 6.5px) 0 0/14px 18px repeat-y}
.tk.off .tk-l{background:#7d8679}.tk.off .big{color:#ECE7D8}
.tk-r{padding:1rem 1.2rem 1rem 1.5rem;flex:1;min-width:0}
.tk-t{font-size:1.15rem;margin:0 0 .35rem;line-height:1.25}
.tk-m{font-size:.92rem;color:var(--mut);display:flex;gap:.5rem;align-items:center;margin-bottom:.15rem}
.tk-m i{color:var(--green)}
.tk-f{display:flex;align-items:center;gap:.6rem;margin-top:.85rem;padding-top:.8rem;border-top:1px dashed #C9C0AA;flex-wrap:wrap}
.sw{width:46px;height:26px;border-radius:99px;border:0;background:#C6C1B3;position:relative;padding:0;transition:.15s;flex:none}
.sw span{position:absolute;left:3px;top:3px;width:20px;height:20px;border-radius:50%;background:#fff;transition:.15s;box-shadow:0 1px 3px rgba(0,0,0,.25)}
.sw.on{background:var(--green)}.sw.on span{left:23px}
.sw-l{font-size:.9rem;font-weight:600}

/* ---------- form bernomor ---------- */
.sec{display:grid;grid-template-columns:54px 1fr;gap:0 1rem;padding:1.5rem 0;border-top:1px solid var(--line)}
.sec:first-of-type{border-top:0;padding-top:.3rem}
.sec-n{font-family:'Fraunces',Georgia,serif;font-size:2.7rem;font-weight:800;color:var(--gold);line-height:1}
.sec h3{font-size:1.3rem;margin:.1rem 0 .2rem}.sec .sub{color:var(--mut);margin-bottom:1rem}
.aside-sticky{position:sticky;top:20px}
.pv-label{font-size:.74rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#9a6f10;margin-bottom:.5rem}

/* ---------- kasir ---------- */
.qtybox{display:inline-flex;border:1px solid #C9C0AA;border-radius:4px;overflow:hidden;background:#FFFDF8}
.qtybox button{border:0;background:#EFE9D8;width:48px;font-size:1.4rem;font-weight:700;color:var(--green)}
.qtybox button:hover{background:var(--green);color:#fff}
.qtybox input{width:84px;border:0;text-align:center;font-weight:700;font-size:1.2rem;background:transparent;-moz-appearance:textfield}
.qtybox input:focus{outline:none;background:#fff}
.rcp{background:#fff;border:1px solid var(--line);padding:1.4rem 1.5rem;position:relative}
.rcp:before,.rcp:after{content:"";position:absolute;left:0;right:0;height:8px;background:radial-gradient(circle at 6px 0,#F3EEE3 5px,transparent 5.5px) 0 0/12px 8px repeat-x}
.rcp:before{top:-1px}.rcp:after{bottom:-1px;transform:scaleY(-1)}
.rcp h3{font-size:1.15rem;margin:0 0 .8rem}
.rcp-row{display:flex;justify-content:space-between;gap:1rem;padding:.3rem 0}
.rcp-row.hemat{color:var(--ok);font-weight:600}
.rcp-row.total{font-family:'Fraunces',Georgia,serif;font-size:1.7rem;font-weight:800;border-top:2px dashed #B9B19C;margin-top:.6rem;padding-top:.8rem;color:var(--green)}
.rcp-promo{background:var(--gold-l);border:1px solid #ecd495;border-radius:4px;padding:.55rem .8rem;font-weight:600;color:#7a5600;margin:.5rem 0}
.rcp-none{background:#F1EDE0;border-radius:4px;padding:.55rem .8rem;color:var(--mut);margin:.5rem 0}

/* ---------- laporan ---------- */
.stat2{padding:1.25rem 1.4rem}
.stat2 .v{font-family:'Fraunces',Georgia,serif;font-size:2rem;font-weight:800;line-height:1.1;color:var(--green)}
.stat2 .l{color:var(--mut);font-size:.92rem;margin-top:.2rem}
.brow{display:grid;grid-template-columns:minmax(150px,1.1fr) 2fr auto;gap:1rem;align-items:center;padding:.7rem 0;border-top:1px dashed #D8D0BD}
.brow:first-child{border-top:0}
.btrack{height:14px;background:#E7E3D6;border-radius:2px;overflow:hidden}
.bfill{height:100%;background:linear-gradient(90deg,var(--green),#3F7A5A)}
@media(max-width:700px){.brow{grid-template-columns:1fr}}

/* ---------- masuk ---------- */
.lg-wrap{min-height:100vh;display:grid;place-items:center;padding:2rem 1rem}
.lg{width:100%;max-width:430px}
.lg-brand{text-align:center;margin-bottom:1.4rem}
.lg-brand .wm{color:var(--green);font-size:2.4rem}.lg-brand .wm em{color:#c18a1b}
.lg-brand p{color:var(--mut);margin:.2rem 0 0}
.lg-card{background:var(--card);border:1px solid var(--line);border-top:5px solid var(--green);border-radius:6px;padding:1.8rem}
.lg-card h2{font-size:1.6rem;margin-bottom:1.2rem}
.demo{background:var(--gold-l);border:1px dashed #d9b45a;border-radius:4px;padding:.7rem .95rem;font-size:.92rem;margin-top:1.2rem}
.foot{text-align:center;color:var(--mut);font-size:.85rem;padding:1.5rem}
@media print{.tb,.ph .kick,.no-print,.foot{display:none!important}.wrap,.ph{max-width:none}}
</style>
