<?php
session_start();
require_once 'db_config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CroisiÃ¨res - Earth Travel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style_flygo.css">
    <style>
    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       RESET & BASE â€” Dark navy like MSC
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter','Segoe UI',sans-serif;color:#fff;overflow-x:hidden;background:#0a0e1a}

    /* Animated BG */
    .bg-image{
        position:fixed;top:0;left:0;width:100%;height:100%;
        background-image:url('https://images.unsplash.com/photo-1548574505-5e239809ee19?q=80&w=3840&auto=format&fit=crop');
        background-position:center;background-size:cover;z-index:-2;
        transition:background-image 1s ease;
    }
    .bg-overlay{
        position:fixed;top:0;left:0;width:100%;height:100%;
        background:linear-gradient(180deg,rgba(10,14,26,0.88) 0%,rgba(10,14,26,0.55) 40%,rgba(10,14,26,0.85) 100%);
        z-index:-1;
    }

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       HERO SECTION â€” MSC full-width immersive
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .cruise-hero{
        padding:130px 30px 44px;text-align:center;position:relative;
    }
    .cruise-hero .hero-badge{
        display:inline-flex;align-items:center;gap:8px;
        background:rgba(255,255,255,.08);backdrop-filter:blur(12px);
        border:1px solid rgba(255,255,255,.12);border-radius:30px;
        padding:10px 22px;font-size:.78rem;font-weight:600;letter-spacing:.8px;margin-bottom:20px;
        color:rgba(255,255,255,.7);animation:fadeIn .8s ease
    }
    .cruise-hero .hero-badge i{color:#00a3ff}
    .cruise-hero h1{font-size:3rem;font-weight:900;letter-spacing:-1px;line-height:1.08;animation:fadeUp .7s ease}
    .cruise-hero h1 span{
        background:linear-gradient(135deg,#00a3ff,#60d5ff);
        -webkit-background-clip:text;-webkit-text-fill-color:transparent;
    }
    .cruise-hero p{font-size:1.08rem;color:rgba(255,255,255,.5);font-weight:400;margin-top:12px;max-width:600px;margin-left:auto;margin-right:auto;animation:fadeUp .9s ease}
    @keyframes fadeIn{from{opacity:0}to{opacity:1}}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       MAIN CONTAINER
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .booking-container{
        max-width:1200px;margin:0 auto 60px;padding:0 20px;
    }

    /* Glass panel */
    .glass-panel{
        background:rgba(255,255,255,.06);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);
        border:1px solid rgba(255,255,255,.10);border-radius:22px;
        box-shadow:0 20px 60px rgba(0,0,0,.3);padding:34px;margin-bottom:24px;
        animation:fadeUp .5s ease
    }

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEPPER â€” Circular icons like vols.php
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .stepper{
        display:flex;justify-content:center;gap:0;
        margin-bottom:40px;position:relative
    }
    .stepper::before{
        content:'';position:absolute;top:22px;left:15%;right:15%;
        height:2px;background:rgba(255,255,255,.15)
    }
    .step{
        display:flex;flex-direction:column;align-items:center;
        position:relative;z-index:1;flex:1;cursor:default
    }
    .step-circle{
        width:44px;height:44px;border-radius:50%;
        background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.25);
        display:flex;align-items:center;justify-content:center;font-size:1rem;
        transition:all .4s ease;color:rgba(255,255,255,.5)
    }
    .step.active .step-circle{
        background:linear-gradient(135deg,#0062e6,#33aeff);
        border-color:#33aeff;color:#fff;
        box-shadow:0 0 20px rgba(0,98,230,.4)
    }
    .step.completed .step-circle{
        background:linear-gradient(135deg,#00b894,#55efc4);
        border-color:#55efc4;color:#fff;
        box-shadow:0 0 12px rgba(0,184,148,.3)
    }
    .step-label{
        margin-top:8px;font-size:.8rem;font-weight:600;
        text-transform:uppercase;letter-spacing:.5px;opacity:.5;transition:opacity .3s
    }
    .step.active .step-label,
    .step.completed .step-label{opacity:1}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEP CONTENT
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .step-content{display:none;animation:fadeUp .45s ease}
    .step-content.active{display:block}
    @keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEP 1 â€” DESTINATIONS TILES + SEARCH
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .section-heading{font-size:1.3rem;font-weight:800;margin-bottom:22px;display:flex;align-items:center;gap:10px}
    .section-heading i{color:#00a3ff;font-size:1.1rem}
    .section-subtext{font-size:.85rem;color:rgba(255,255,255,.45);margin-top:-16px;margin-bottom:22px}

    /* Destination tiles grid â€” MSC style clickable regions */
    .dest-tiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(155px,1fr));gap:14px;margin-bottom:28px}
    .dest-tile{
        position:relative;border-radius:14px;overflow:hidden;cursor:pointer;
        height:130px;transition:all .3s;border:2px solid transparent
    }
    .dest-tile img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
    .dest-tile:hover img{transform:scale(1.08)}
    .dest-tile::after{
        content:'';position:absolute;inset:0;
        background:linear-gradient(to top,rgba(0,0,0,.75) 0%,rgba(0,0,0,.15) 60%);transition:background .3s
    }
    .dest-tile:hover::after{background:linear-gradient(to top,rgba(0,87,183,.7) 0%,rgba(0,0,0,.1) 60%)}
    .dest-tile.selected{border-color:#00a3ff;box-shadow:0 0 18px rgba(0,163,255,.35)}
    .dest-tile.selected::after{background:linear-gradient(to top,rgba(0,87,183,.8) 0%,rgba(0,100,200,.25) 60%)}
    .dest-tile .tile-label{
        position:absolute;bottom:0;left:0;right:0;z-index:1;padding:12px;
    }
    .dest-tile .tile-label h4{font-size:.88rem;font-weight:700;line-height:1.2}
    .dest-tile .tile-label span{font-size:.68rem;color:rgba(255,255,255,.65)}
    .dest-tile .tile-check{
        position:absolute;top:8px;right:8px;z-index:2;
        width:24px;height:24px;border-radius:50%;background:#00a3ff;
        display:none;align-items:center;justify-content:center;font-size:.65rem
    }
    .dest-tile.selected .tile-check{display:flex}

    /* Search filters row */
    .filters-row{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px;margin-bottom:20px}
    .filter-group label{display:block;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:rgba(255,255,255,.4);margin-bottom:6px}
    .filter-group label i{margin-right:5px;color:#00a3ff}
    .filter-group select,.filter-group input{
        width:100%;padding:12px 14px;background:rgba(255,255,255,.05);
        border:1px solid rgba(255,255,255,.1);border-radius:10px;color:#fff;font-size:.88rem;
        font-family:inherit;outline:none;transition:all .3s;appearance:none;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2300a3ff' viewBox='0 0 16 16'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        background-repeat:no-repeat;background-position:right 12px center
    }
    .filter-group select:focus,.filter-group input:focus{border-color:#00a3ff;box-shadow:0 0 0 3px rgba(0,163,255,.1)}
    .filter-group select option{background:#111827;color:#fff}
    .filter-group select optgroup{background:#111827;color:rgba(255,255,255,.5);font-weight:700;font-style:normal;font-size:.75rem;letter-spacing:.5px}
    .filter-group select optgroup option{color:#fff;font-weight:400;font-size:.88rem}

    /* Pax inline counters */
    .pax-inline{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:24px}
    .pax-box{
        display:flex;align-items:center;justify-content:space-between;
        background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
        border-radius:12px;padding:12px 16px
    }
    .pax-box-label .pbl-main{font-size:.88rem;font-weight:600}
    .pax-box-label .pbl-sub{font-size:.68rem;color:rgba(255,255,255,.35)}
    .pax-box-controls{display:flex;align-items:center;gap:10px}
    .pax-btn{
        width:32px;height:32px;border-radius:50%;border:1.5px solid rgba(255,255,255,.15);
        background:transparent;color:#fff;font-size:1rem;cursor:pointer;
        display:flex;align-items:center;justify-content:center;transition:all .2s
    }
    .pax-btn:hover:not(:disabled){background:rgba(0,163,255,.15);border-color:#00a3ff}
    .pax-btn:disabled{opacity:.2;cursor:not-allowed}
    .pax-val{font-size:1.1rem;font-weight:700;min-width:20px;text-align:center}

    /* CTA search button */
    .cta-search{
        display:flex;align-items:center;justify-content:center;gap:10px;
        width:100%;max-width:420px;margin:0 auto;padding:16px 40px;
        background:linear-gradient(135deg,#0057b7,#00a3ff);color:#fff;border:none;
        border-radius:14px;font-size:1rem;font-weight:700;cursor:pointer;
        transition:all .35s;letter-spacing:.3px;position:relative;overflow:hidden
    }
    .cta-search::before{
        content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
        background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);
        transition:left .5s ease
    }
    .cta-search:hover::before{left:100%}
    .cta-search:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 10px 30px rgba(0,87,183,.45)}
    .cta-search:disabled{opacity:.35;cursor:not-allowed;transform:none;box-shadow:none}
    .cta-search:disabled::before{display:none}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEP 2 â€” RESULTS (MSC card style)
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    /* Toolbar */
    .results-toolbar{
        display:flex;align-items:center;justify-content:space-between;
        padding:12px 0;margin-bottom:16px;border-bottom:1px solid rgba(255,255,255,.06);flex-wrap:wrap;gap:12px
    }
    .results-count{font-size:.85rem;color:rgba(255,255,255,.5)}
    .results-count strong{color:#fff}
    .sort-group{display:flex;align-items:center;gap:8px}
    .sort-group label{font-size:.72rem;font-weight:600;color:rgba(255,255,255,.4);text-transform:uppercase}
    .sort-group select{
        padding:8px 12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);
        border-radius:8px;color:#fff;font-size:.82rem;font-family:inherit;outline:none;cursor:pointer
    }
    .sort-group select option{background:#111827}

    /* Loading */
    .loading-anim{text-align:center;padding:80px 20px}
    .loading-anim .spinner{width:48px;height:48px;border:3px solid rgba(255,255,255,.06);border-top-color:#00a3ff;border-radius:50%;animation:spin .75s linear infinite;margin:0 auto 18px}
    @keyframes spin{to{transform:rotate(360deg)}}
    .loading-anim p{color:rgba(255,255,255,.4);font-size:.9rem;font-weight:500}

    /* Cruise card â€” MSC wide-card style */
    .cruise-card{
        display:grid;grid-template-columns:300px 1fr;
        background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);
        border-radius:16px;overflow:hidden;margin-bottom:18px;transition:all .35s;
        cursor:pointer;position:relative
    }
    .cruise-card:hover{background:rgba(255,255,255,.07);border-color:rgba(0,163,255,.2);transform:translateY(-2px);box-shadow:0 12px 40px rgba(0,0,0,.3)}
    .cruise-card.selected{border-color:#00a3ff;background:rgba(0,87,183,.1);box-shadow:0 0 28px rgba(0,163,255,.18)}
    .cruise-card .card-badge-check{
        position:absolute;top:14px;left:14px;z-index:3;
        width:30px;height:30px;border-radius:50%;
        background:#00b894;display:none;align-items:center;justify-content:center;
        color:#fff;font-size:.72rem;box-shadow:0 2px 10px rgba(0,184,148,.5)
    }
    .cruise-card.selected .card-badge-check{display:flex}

    /* Card Image */
    .card-img{position:relative;overflow:hidden}
    .card-img img{width:100%;height:100%;min-height:260px;object-fit:cover;transition:transform .5s}
    .cruise-card:hover .card-img img{transform:scale(1.05)}
    .card-img .img-overlay{
        position:absolute;inset:0;
        background:linear-gradient(to right,rgba(0,0,0,.02) 0%,rgba(0,0,0,.45) 100%)
    }
    .card-img .ship-tag{
        position:absolute;top:12px;right:12px;
        background:rgba(0,0,0,.55);backdrop-filter:blur(8px);
        padding:5px 12px;border-radius:20px;font-size:.7rem;font-weight:600;
        display:flex;align-items:center;gap:6px
    }
    .card-img .ship-tag i{color:#00a3ff}
    .card-img .duration-tag{
        position:absolute;bottom:12px;left:12px;
        background:linear-gradient(135deg,#0057b7,#00a3ff);
        padding:6px 14px;border-radius:10px;font-size:.78rem;font-weight:700;
        display:flex;align-items:center;gap:6px
    }

    /* Card Body */
    .card-body{padding:22px;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;min-width:0}
    .card-body .cruise-name{font-size:1.2rem;font-weight:800;margin-bottom:4px;line-height:1.2}
    .card-body .cruise-region{font-size:.75rem;color:rgba(255,255,255,.45);font-weight:500;margin-bottom:12px;text-transform:uppercase;letter-spacing:.5px}

    /* Itinerary timeline â€” MSC style horizontal */
    .itinerary-timeline{
        display:flex;align-items:flex-start;gap:0;margin-bottom:16px;
        padding-bottom:8px;overflow:hidden;position:relative
    }
    .timeline-port{
        display:flex;flex-direction:column;align-items:center;min-width:62px;max-width:72px;position:relative;flex-shrink:0
    }
    .timeline-port .port-dot{
        width:10px;height:10px;border-radius:50%;background:#00a3ff;
        border:2px solid rgba(0,163,255,.3);position:relative;z-index:1;flex-shrink:0
    }
    .timeline-port:first-child .port-dot,.timeline-port:last-child .port-dot{
        width:14px;height:14px;background:#fff;border-color:#00a3ff
    }
    .timeline-port .port-img{
        width:40px;height:40px;border-radius:8px;object-fit:cover;
        margin-top:6px;border:1.5px solid rgba(255,255,255,.12);transition:all .2s
    }
    .timeline-port .port-img:hover{border-color:#00a3ff;transform:scale(1.08)}
    .timeline-port .port-name{font-size:.6rem;color:rgba(255,255,255,.5);text-align:center;margin-top:3px;max-width:64px;line-height:1.15;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .timeline-connector{
        width:18px;min-width:18px;height:2px;background:linear-gradient(90deg,#00a3ff,rgba(0,163,255,.3));
        margin-top:4px;align-self:flex-start;flex-shrink:0
    }
    .timeline-more{
        display:flex;flex-direction:column;align-items:center;min-width:50px;flex-shrink:0;
        justify-content:center;padding-top:0
    }
    .timeline-more span{
        display:flex;align-items:center;justify-content:center;
        width:36px;height:36px;border-radius:50%;
        background:rgba(0,163,255,.12);border:1.5px dashed rgba(0,163,255,.35);
        font-size:.65rem;font-weight:700;color:#60d5ff;margin-top:6px
    }
    .timeline-more .port-name{font-size:.58rem;color:rgba(255,255,255,.35);margin-top:3px}

    /* Date pills â€” multiple departure dates */
    .date-pills{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
    .date-pill{
        padding:6px 14px;border-radius:8px;font-size:.75rem;font-weight:600;
        background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
        cursor:pointer;transition:all .25s;white-space:nowrap
    }
    .date-pill:hover{border-color:rgba(0,163,255,.3);background:rgba(0,163,255,.08)}
    .date-pill.active{background:rgba(0,163,255,.15);border-color:#00a3ff;color:#60d5ff}
    .date-pill i{margin-right:4px;font-size:.65rem}

    /* Price zone */
    .card-price-zone{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-top:auto;padding-top:14px;border-top:1px solid rgba(255,255,255,.06)}
    .card-price-zone .price-label{font-size:.68rem;color:rgba(255,255,255,.35);text-transform:uppercase;font-weight:600}
    .card-price-zone .price-amount{font-size:1.5rem;font-weight:900;color:#00a3ff;line-height:1}
    .card-price-zone .price-suffix{font-size:.72rem;color:rgba(255,255,255,.4);font-weight:400}
    .card-price-zone .select-btn{
        padding:11px 24px;background:linear-gradient(135deg,#0057b7,#00a3ff);color:#fff;
        border:none;border-radius:10px;font-size:.82rem;font-weight:700;cursor:pointer;
        transition:all .3s;white-space:nowrap;flex-shrink:0;position:relative;overflow:hidden;
        display:flex;align-items:center;gap:6px
    }
    .card-price-zone .select-btn::before{
        content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
        background:linear-gradient(90deg,transparent,rgba(255,255,255,.18),transparent);
        transition:left .4s ease
    }
    .card-price-zone .select-btn:hover::before{left:100%}
    .card-price-zone .select-btn:hover{box-shadow:0 4px 16px rgba(0,87,183,.4);transform:translateY(-1px)}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEP 3 â€” EXPERIENCE TIERS (MSC Bella/Fantastica/Aurea/YachtClub)
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    /* Recap banner */
    .recap-mini{
        display:flex;align-items:center;gap:18px;
        background:linear-gradient(135deg,rgba(0,87,183,.12),rgba(0,163,255,.06));
        border:1px solid rgba(0,163,255,.15);
        border-radius:14px;padding:14px 18px;margin-bottom:28px;flex-wrap:wrap
    }
    .recap-mini img{width:80px;height:54px;border-radius:10px;object-fit:cover;border:1px solid rgba(255,255,255,.1)}
    .recap-mini .rm-info{flex:1}
    .recap-mini .rm-info h4{font-size:.95rem;font-weight:700}
    .recap-mini .rm-info p{font-size:.75rem;color:rgba(255,255,255,.45);margin-top:2px}
    .recap-mini .rm-date{
        padding:8px 16px;background:rgba(0,163,255,.12);border:1px solid rgba(0,163,255,.25);
        border-radius:10px;font-size:.78rem;font-weight:600;color:#60d5ff;white-space:nowrap
    }

    /* Experience tiers */
    .tier-heading{font-size:1.15rem;font-weight:800;margin-bottom:6px}
    .tier-subtext{font-size:.82rem;color:rgba(255,255,255,.4);margin-bottom:22px}

    .tier-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:34px}
    .tier-card{
        background:rgba(255,255,255,.04);border:2px solid rgba(255,255,255,.07);
        border-radius:16px;padding:0;cursor:pointer;transition:all .35s;overflow:hidden;position:relative
    }
    .tier-card:hover{background:rgba(255,255,255,.07);border-color:rgba(0,163,255,.2);transform:translateY(-4px);box-shadow:0 12px 30px rgba(0,0,0,.3)}
    .tier-card.selected{border-color:#00a3ff;background:rgba(0,87,183,.12);box-shadow:0 0 24px rgba(0,163,255,.2)}
    .tier-card.selected::after{
        content:'\f00c';font-family:'Font Awesome 6 Free';font-weight:900;
        position:absolute;top:12px;left:12px;z-index:3;
        width:24px;height:24px;border-radius:50%;background:#00b894;
        display:flex;align-items:center;justify-content:center;color:#fff;font-size:.6rem
    }
    .tier-card .tier-header{
        background:linear-gradient(135deg,var(--tier-c1),var(--tier-c2));
        padding:20px 16px;text-align:center;position:relative
    }
    .tier-card .tier-header h4{font-size:1.05rem;font-weight:800;letter-spacing:.3px}
    .tier-card .tier-header p{font-size:.7rem;opacity:.7;margin-top:3px}
    .tier-card .tier-body{padding:18px 16px}
    .tier-card .tier-features{list-style:none;padding:0;margin:0 0 16px}
    .tier-card .tier-features li{
        font-size:.74rem;padding:6px 0;color:rgba(255,255,255,.6);
        display:flex;align-items:flex-start;gap:8px;line-height:1.3;
        border-bottom:1px solid rgba(255,255,255,.03)
    }
    .tier-card .tier-features li:last-child{border-bottom:none}
    .tier-card .tier-features li i{color:#00b894;font-size:.62rem;margin-top:3px;width:14px;flex-shrink:0}
    .tier-card .tier-features li.disabled{color:rgba(255,255,255,.18)}
    .tier-card .tier-features li.disabled i{color:rgba(255,255,255,.1)}
    .tier-card .tier-price{text-align:center;padding-top:14px;border-top:1px solid rgba(255,255,255,.06)}
    .tier-card .tier-price .tp-amount{font-size:1.5rem;font-weight:900;color:#00a3ff}
    .tier-card .tier-price .tp-label{font-size:.68rem;color:rgba(255,255,255,.35)}
    .tier-card .tier-best{
        position:absolute;top:0;right:0;background:linear-gradient(135deg,#f39c12,#e67e22);color:#fff;
        font-size:.6rem;font-weight:800;padding:4px 12px;border-radius:0 0 0 10px;text-transform:uppercase;letter-spacing:.5px
    }

    /* Cabin type selector */
    .cabin-heading{font-size:1.15rem;font-weight:800;margin-bottom:6px}
    .cabin-subtext{font-size:.82rem;color:rgba(255,255,255,.4);margin-bottom:20px}
    .cabin-options{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .cabin-opt{
        background:rgba(255,255,255,.04);border:2px solid rgba(255,255,255,.07);
        border-radius:16px;overflow:hidden;cursor:pointer;transition:all .35s;position:relative
    }
    .cabin-opt:hover{background:rgba(255,255,255,.07);border-color:rgba(0,163,255,.2);transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.25)}
    .cabin-opt.selected{border-color:#00a3ff;background:rgba(0,87,183,.12);box-shadow:0 0 20px rgba(0,163,255,.15)}
    .cabin-opt .cabin-opt-img{width:100%;height:120px;object-fit:cover;transition:transform .5s}
    .cabin-opt:hover .cabin-opt-img{transform:scale(1.05)}
    .cabin-opt .cabin-opt-body{padding:16px}
    .cabin-opt .cabin-opt-body h5{font-size:.9rem;font-weight:700;margin-bottom:5px;display:flex;align-items:center;gap:6px}
    .cabin-opt .cabin-opt-body p{font-size:.72rem;color:rgba(255,255,255,.4);line-height:1.35}
    .cabin-opt .cabin-opt-price{
        text-align:center;padding:12px;border-top:1px solid rgba(255,255,255,.05);
        font-size:.85rem;font-weight:700;color:#00a3ff;
        background:rgba(0,163,255,.04)
    }
    .cabin-opt .sel-check{
        position:absolute;top:10px;right:10px;width:24px;height:24px;border-radius:50%;
        background:#00b894;display:none;align-items:center;justify-content:center;
        color:#fff;font-size:.62rem;box-shadow:0 2px 8px rgba(0,184,148,.4)
    }
    .cabin-opt.selected .sel-check{display:flex}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEP 4 â€” PASSENGERS
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .pax-heading{font-size:1.2rem;font-weight:800;text-align:center;margin-bottom:8px}
    .pax-heading i{color:#00a3ff;margin-right:8px}
    .pax-subtext{text-align:center;font-size:.82rem;color:rgba(255,255,255,.4);margin-bottom:24px}

    .pax-card{
        background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);
        border-radius:16px;padding:22px;margin-bottom:16px;transition:border-color .3s
    }
    .pax-card:hover{border-color:rgba(0,163,255,.15)}
    .pax-card h3{font-size:.9rem;font-weight:700;margin-bottom:16px;display:flex;align-items:center;gap:8px}
    .pax-card h3 i{color:#00a3ff}
    .pax-card h3 .badge{
        padding:3px 12px;border-radius:14px;font-size:.65rem;font-weight:700;
        background:linear-gradient(135deg,#0057b7,#00a3ff);color:#fff
    }
    .pax-form-row{display:grid;grid-template-columns:100px 1fr 1fr 130px 140px;gap:12px}
    .pax-form-row select,.pax-form-row input{
        width:100%;padding:11px 14px;background:rgba(255,255,255,.05);
        border:1.5px solid rgba(255,255,255,.1);border-radius:10px;color:#fff;
        font-size:.85rem;font-family:inherit;outline:none;transition:all .3s
    }
    .pax-form-row select:focus,.pax-form-row input:focus{border-color:#00a3ff;box-shadow:0 0 0 3px rgba(0,163,255,.1);background:rgba(255,255,255,.07)}
    .pax-form-row select option{background:#111827}
    .pax-form-row input::placeholder{color:rgba(255,255,255,.25)}
    .pax-form-row input[type="date"]{color-scheme:dark}
    .pax-form-row input[type="date"]::-webkit-calendar-picker-indicator{filter:brightness(.7) invert(.5) sepia(1) saturate(5) hue-rotate(185deg);cursor:pointer;opacity:.7;transition:opacity .2s}
    .pax-form-row input[type="date"]::-webkit-calendar-picker-indicator:hover{opacity:1}

    .contact-block{
        background:linear-gradient(135deg,rgba(0,87,183,.08),rgba(0,163,255,.04));
        border:1px solid rgba(0,163,255,.12);
        border-radius:16px;padding:22px;margin-top:18px
    }
    .contact-block h3{font-size:.9rem;font-weight:700;margin-bottom:16px}
    .contact-block h3 i{color:#00a3ff;margin-right:8px}
    .contact-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .contact-row input{
        width:100%;padding:12px 14px;background:rgba(255,255,255,.05);
        border:1.5px solid rgba(255,255,255,.1);border-radius:10px;color:#fff;
        font-size:.85rem;font-family:inherit;outline:none;transition:all .3s
    }
    .contact-row input:focus{border-color:#00a3ff;box-shadow:0 0 0 3px rgba(0,163,255,.1)}
    .contact-row input::placeholder{color:rgba(255,255,255,.25)}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       STEP 5 â€” SUMMARY (MSC overview style)
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .summary-hero{
        width:100%;height:220px;border-radius:18px;overflow:hidden;position:relative;margin-bottom:26px
    }
    .summary-hero img{width:100%;height:100%;object-fit:cover;transition:transform 8s ease}
    .summary-hero:hover img{transform:scale(1.05)}
    .summary-hero::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 30%,rgba(10,14,26,.9) 100%)}
    .summary-hero .sh-info{position:absolute;bottom:20px;left:24px;z-index:1}
    .summary-hero .sh-info h2{font-size:1.5rem;font-weight:900;text-shadow:0 2px 12px rgba(0,0,0,.5)}
    .summary-hero .sh-info p{font-size:.82rem;color:rgba(255,255,255,.65);margin-top:4px}

    .summary-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px}
    .sum-block{
        background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);
        border-radius:16px;padding:22px;transition:border-color .3s
    }
    .sum-block:hover{border-color:rgba(0,163,255,.12)}
    .sum-block h4{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.35);margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,.05)}
    .sum-block h4 i{color:#00a3ff;margin-right:6px}
    .sum-row{display:flex;justify-content:space-between;padding:7px 0;font-size:.85rem}
    .sum-row+.sum-row{border-top:1px solid rgba(255,255,255,.03)}
    .sum-row .sl{color:rgba(255,255,255,.45)}
    .sum-row .sv{font-weight:600}

    .sum-block-full{grid-column:1 / -1}

    /* Escales strip in summary */
    .sum-escales{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
    .sum-escale{display:flex;align-items:center;gap:7px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.06);border-radius:10px;padding:6px 12px 6px 6px;font-size:.75rem;transition:all .2s}
    .sum-escale:hover{background:rgba(0,163,255,.08);border-color:rgba(0,163,255,.15)}
    .sum-escale img{width:32px;height:32px;border-radius:8px;object-fit:cover}

    /* Price summary */
    .price-summary{display:flex;flex-direction:column;gap:10px}
    .ps-row{display:flex;justify-content:space-between;font-size:.88rem;padding:4px 0}
    .ps-row.discount{color:#55efc4;font-weight:600}
    .ps-row.total{padding-top:14px;border-top:2px solid rgba(0,163,255,.2);font-size:1.35rem;font-weight:900;margin-top:4px}
    .ps-row.total .psv{color:#00a3ff}

    .sum-pax{display:flex;align-items:center;gap:10px;padding:8px 12px;background:rgba(255,255,255,.03);border-radius:10px;margin-bottom:8px;font-size:.82rem;border:1px solid rgba(255,255,255,.04)}
    .sum-pax i{color:#00a3ff;width:16px}
    .sum-pax .sp-badge{font-size:.6rem;padding:2px 10px;border-radius:10px;background:rgba(0,163,255,.12);color:#60d5ff;font-weight:700}

    /* Extras add-on section */
    .extras-heading{font-size:1rem;font-weight:700;margin-bottom:16px}
    .extras-heading i{color:#f39c12;margin-right:8px}
    .extras-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:26px}
    .extra-card{
        background:rgba(255,255,255,.03);border:2px solid rgba(255,255,255,.06);
        border-radius:14px;padding:18px;cursor:pointer;transition:all .3s;text-align:center;
        position:relative
    }
    .extra-card:hover{background:rgba(255,255,255,.06);border-color:rgba(243,156,18,.2);transform:translateY(-2px)}
    .extra-card.selected{border-color:#f39c12;background:rgba(243,156,18,.08);box-shadow:0 0 18px rgba(243,156,18,.12)}
    .extra-card.selected::after{
        content:'\\f00c';font-family:'Font Awesome 6 Free';font-weight:900;
        position:absolute;top:8px;right:8px;width:20px;height:20px;border-radius:50%;
        background:#f39c12;display:flex;align-items:center;justify-content:center;
        color:#fff;font-size:.55rem
    }
    .extra-card .ex-icon{font-size:1.8rem;margin-bottom:10px}
    .extra-card .ex-name{font-size:.84rem;font-weight:700;margin-bottom:4px}
    .extra-card .ex-desc{font-size:.7rem;color:rgba(255,255,255,.35);margin-bottom:10px;line-height:1.35}
    .extra-card .ex-price{font-size:1rem;font-weight:800;color:#f39c12}

    /* Confirm button */
    .confirm-btn{
        display:flex;align-items:center;justify-content:center;gap:10px;
        width:100%;max-width:520px;margin:30px auto 0;padding:18px 24px;
        background:linear-gradient(135deg,#00b894,#55efc4);color:#0a1628;border:none;
        border-radius:14px;font-size:1.1rem;font-weight:800;cursor:pointer;
        transition:all .35s;position:relative;overflow:hidden
    }
    .confirm-btn::before{
        content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
        background:linear-gradient(90deg,transparent,rgba(255,255,255,.2),transparent);
        transition:left .6s ease
    }
    .confirm-btn:hover::before{left:100%}
    .confirm-btn:hover{transform:translateY(-3px);box-shadow:0 12px 35px rgba(0,184,148,.4)}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       NAV BUTTONS
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    .nav-btns{display:flex;justify-content:space-between;margin-top:32px;gap:14px}
    .nbtn{
        padding:13px 28px;border:none;border-radius:12px;font-size:.88rem;font-weight:700;
        cursor:pointer;transition:all .3s;display:flex;align-items:center;gap:8px
    }
    .nbtn-primary{background:linear-gradient(135deg,#0057b7,#00a3ff);color:#fff;position:relative;overflow:hidden}
    .nbtn-primary::before{
        content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;
        background:linear-gradient(90deg,transparent,rgba(255,255,255,.15),transparent);
        transition:left .5s ease
    }
    .nbtn-primary:hover::before{left:100%}
    .nbtn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,87,183,.4)}
    .nbtn-primary:disabled{opacity:.35;cursor:not-allowed;transform:none;box-shadow:none}
    .nbtn-primary:disabled::before{display:none}
    .nbtn-ghost{background:rgba(255,255,255,.06);color:rgba(255,255,255,.6);border:1px solid rgba(255,255,255,.1)}
    .nbtn-ghost:hover{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.2)}

    /* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
       RESPONSIVE
    â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
    @media(max-width:1024px){
        .tier-grid,.cabin-options{grid-template-columns:repeat(2,1fr)}
        .cruise-card{grid-template-columns:260px 1fr}
    }
    @media(max-width:768px){
        .cruise-hero{padding:100px 16px 28px}
        .cruise-hero h1{font-size:2rem}
        .glass-panel{padding:20px 16px;border-radius:14px}
        .filters-row{grid-template-columns:1fr 1fr}
        .pax-inline{grid-template-columns:1fr}
        .dest-tiles{grid-template-columns:repeat(auto-fill,minmax(130px,1fr))}
        .cruise-card{grid-template-columns:1fr}
        .card-img img{min-height:200px}
        .tier-grid,.cabin-options{grid-template-columns:1fr}
        .pax-form-row{grid-template-columns:1fr 1fr}
        .summary-grid{grid-template-columns:1fr}
        .extras-grid{grid-template-columns:repeat(2,1fr)}
        .nav-btns{flex-direction:column-reverse}
        .nav-btns .nbtn{justify-content:center}
        .stepper{gap:0;margin-bottom:24px}
        .contact-row{grid-template-columns:1fr}
        .card-price-zone{flex-direction:column;align-items:flex-start;gap:12px}
        .card-price-zone .select-btn{width:100%;justify-content:center;text-align:center}
    }
    @media(max-width:480px){
        .cruise-hero h1{font-size:1.5rem}
        .step-label{font-size:.6rem}
        .filters-row{grid-template-columns:1fr}
        .date-pills{overflow-x:auto;flex-wrap:nowrap}
        .extras-grid{grid-template-columns:1fr}
        .pax-form-row{grid-template-columns:1fr}
        .summary-hero{height:160px}
    }

    /* â•â•â• Custom Select Dropdowns â•â•â• */
    .custom-select{position:relative;width:100%}
    .custom-select>select{display:none}
    .cs-display{
        padding:12px 40px 12px 14px;
        background:rgba(255,255,255,0.05);
        border:1px solid rgba(255,255,255,0.1);
        border-radius:10px;
        color:#fff;
        font-size:0.88rem;
        font-family:inherit;
        cursor:pointer;
        transition:all 0.3s;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2300a3ff' viewBox='0 0 16 16'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
        background-repeat:no-repeat;
        background-position:right 12px center;
        background-size:12px;
        user-select:none;
        white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
    }
    .custom-select.open .cs-display{border-color:#00a3ff;box-shadow:0 0 0 3px rgba(0,163,255,0.1)}
    .cs-display.placeholder{color:rgba(255,255,255,0.4)}
    .cs-panel{
        position:absolute;top:calc(100% + 6px);left:0;right:0;
        background:linear-gradient(135deg,#111827 0%,#0f172a 100%);
        border:1px solid rgba(255,255,255,0.12);border-radius:10px;
        max-height:260px;overflow-y:auto;z-index:1000;
        opacity:0;transform:translateY(-8px);pointer-events:none;
        transition:opacity 0.25s ease,transform 0.25s ease;
        box-shadow:0 12px 40px rgba(0,0,0,0.5);padding:6px 0;
    }
    .custom-select.open .cs-panel{opacity:1;transform:translateY(0);pointer-events:all}
    .cs-option{
        padding:10px 16px;color:rgba(255,255,255,0.85);cursor:pointer;
        transition:background 0.15s,color 0.15s,padding-left 0.15s;
        font-size:0.88rem;border-radius:6px;margin:2px 6px;
    }
    .cs-option:hover{background:rgba(0,163,255,0.12);color:#fff;padding-left:20px}
    .cs-option.selected{background:rgba(0,163,255,0.18);color:#00a3ff}
    .cs-group{
        padding:10px 16px 4px;font-size:0.72rem;color:rgba(255,255,255,0.35);
        font-weight:700;text-transform:uppercase;letter-spacing:1px;
        border-top:1px solid rgba(255,255,255,0.06);margin-top:4px;
    }
    .cs-group:first-child{border-top:none;margin-top:0}
    .cs-panel::-webkit-scrollbar{width:5px}
    .cs-panel::-webkit-scrollbar-track{background:transparent}
    .cs-panel::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.12);border-radius:3px}
    .pax-form-row .cs-display{padding:11px 36px 11px 14px;font-size:0.85rem;border-radius:10px}
    .pax-form-row .cs-option{padding:8px 12px;font-size:0.82rem}
    .pax-form-row .cs-panel{border-radius:10px}
    .sort-group .custom-select{width:auto;display:inline-block;min-width:160px}
    .sort-group .cs-display{padding:8px 32px 8px 12px;font-size:0.82rem;border-radius:8px}
    .sort-group .cs-option{padding:8px 12px;font-size:0.82rem}
    .sort-group .cs-panel{border-radius:8px;min-width:180px}
    @media(max-width:600px){
        .cs-panel{max-height:200px}
    }
    </style>
</head>
<body>

<div class="bg-image" id="bgImage"></div>
<div class="bg-overlay"></div>

<!-- â•â•â• NAVBAR â•â•â• -->
<header class="navbar">
    <div class="logo" style="display:flex;align-items:center;gap:15px">
        <a href="../../index.php?page=portfolio" title="Retour au Portfolio" style="color:#fff;text-decoration:none;display:flex;align-items:center;padding:8px 15px;background:rgba(255,255,255,.1);border-radius:8px;transition:all .3s" onmouseover="this.style.background='rgba(255,255,255,.2)'" onmouseout="this.style.background='rgba(255,255,255,.1)'">
            <i class="fa-solid fa-arrow-left" style="margin-right:8px"></i><span style="font-size:.9rem">Portfolio</span>
        </a>
        <span style="font-weight:800;font-size:1.8rem;letter-spacing:1px">EARTH TRAVEL</span>
    </div>
    <nav class="nav-links">
        <a href="news.php">News</a>
        <a href="vols.php">Vols</a>
        <a href="croisieres.php" class="active">CroisiÃ¨res</a>
        <a href="contact_view.php">Contact</a>
    </nav>
    <div class="nav-actions">
        <a href="panier.php" title="Voir mon panier" style="color:#fff;text-decoration:none;position:relative;margin-right:20px">
            <i class="fa-solid fa-cart-shopping" style="font-size:1.2rem"></i>
            <span id="cart-count" style="background:#f1c40f;color:#333;border-radius:50%;padding:2px 6px;font-size:.7rem;position:absolute;top:-8px;right:-8px;font-weight:bold">
                <?php echo isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0; ?>
            </span>
        </a>
        <!-- Inbox -->
        <div class="inbox-wrapper">
            <button class="inbox-btn" id="inboxBtn" title="BoÃ®te de rÃ©ception">
                <i class="fa-solid fa-bell"></i>
                <span class="inbox-badge" id="inboxBadge">0</span>
            </button>
            <div class="inbox-dropdown" id="inboxDropdown">
                <div class="inbox-header"><h4><i class="fa-solid fa-inbox" style="margin-right:8px;"></i>Notifications</h4><span id="inboxCountLabel"></span></div>
                <div id="inboxList"></div>
            </div>
        </div>
        <div class="user-greeting">
            <?php if(isset($_SESSION['user'])): ?>
                    <i class="fa-solid fa-circle" style="color:#2ecc71;font-size:10px;margin-right:5px"></i>
                    <a href="dashboard.php" style="color:#fff;text-decoration:none;font-weight:700">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> !</a>
            <?php else: ?>
                <i class="fa-solid fa-circle" style="color:#e74c3c;font-size:10px;margin-right:5px"></i>
                <a href="login.php">Hello, Sign In !</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php include 'includes/promo_inbox.php'; ?>

<!-- â•â•â• HERO â•â•â• -->
<div class="cruise-hero">
    <div class="hero-badge"><i class="fa-solid fa-ship"></i> CROISIÃˆRES 2026 â€” 2027</div>
    <h1>Explorez le monde<br>depuis <span>nos navires</span></h1>
    <p>DÃ©couvrez nos itinÃ©raires d'exception vers les plus belles destinations du monde</p>
</div>

<div class="booking-container">

    <!-- STEPPER -->
    <div class="stepper" id="stepperBar">
        <div class="step active" data-step="1">
            <div class="step-circle"><i class="fa-solid fa-magnifying-glass"></i></div>
            <div class="step-label">Recherche</div>
        </div>
        <div class="step" data-step="2">
            <div class="step-circle"><i class="fa-solid fa-ship"></i></div>
            <div class="step-label">ItinÃ©raires</div>
        </div>
        <div class="step" data-step="3">
            <div class="step-circle"><i class="fa-solid fa-bed"></i></div>
            <div class="step-label">Cabine</div>
        </div>
        <div class="step" data-step="4">
            <div class="step-circle"><i class="fa-solid fa-user"></i></div>
            <div class="step-label">Passagers</div>
        </div>
        <div class="step" data-step="5">
            <div class="step-circle"><i class="fa-solid fa-check-circle"></i></div>
            <div class="step-label">Confirmation</div>
        </div>
    </div>

    <!-- â•â•â•â•â•â•â•â• STEP 1 â€” DESTINATION & SEARCH â•â•â•â•â•â•â•â• -->
    <div class="step-content active" id="step1">
        <div class="glass-panel">
            <h3 class="section-heading"><i class="fa-solid fa-compass"></i> Choisissez votre destination</h3>

            <div class="dest-tiles" id="destTiles"></div>

            <h3 class="section-heading" style="margin-top:8px"><i class="fa-solid fa-sliders"></i> Affinez votre recherche</h3>

            <div class="filters-row">
                <div class="filter-group">
                    <label><i class="fa-solid fa-anchor"></i> Port de dÃ©part</label>
                    <select id="portDepart">
                        <option value="marseille">Marseille</option>
                        <option value="nice">Nice / Villefranche</option>
                        <option value="barcelone">Barcelone</option>
                        <option value="genes">GÃªnes</option>
                        <option value="civitavecchia">Rome / Civitavecchia</option>
                        <option value="venise">Venise</option>
                        <option value="southampton">Southampton</option>
                        <option value="miami">Miami</option>
                        <option value="fort-de-france">Fort-de-France</option>
                        <option value="pointe-a-pitre">Pointe-Ã -Pitre</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fa-regular fa-calendar"></i> Mois de dÃ©part</label>
                    <select id="monthDepart" onchange="checkReady()">
                        <option value="">â€” Mois â€”</option>
                        <option value="2026-03">Mars 2026</option>
                        <option value="2026-04">Avril 2026</option>
                        <option value="2026-05">Mai 2026</option>
                        <option value="2026-06">Juin 2026</option>
                        <option value="2026-07">Juillet 2026</option>
                        <option value="2026-08">AoÃ»t 2026</option>
                        <option value="2026-09">Septembre 2026</option>
                        <option value="2026-10">Octobre 2026</option>
                        <option value="2026-11">Novembre 2026</option>
                        <option value="2026-12">DÃ©cembre 2026</option>
                        <option value="2027-01">Janvier 2027</option>
                        <option value="2027-02">FÃ©vrier 2027</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fa-solid fa-moon"></i> DurÃ©e</label>
                    <select id="duration">
                        <option value="">Toutes durÃ©es</option>
                        <option value="short">3 â€” 5 nuits</option>
                        <option value="medium">6 â€” 9 nuits</option>
                        <option value="long">10 â€” 14 nuits</option>
                        <option value="grand">15+ nuits</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fa-solid fa-ship"></i> Navire</label>
                    <select id="shipFilter">
                        <option value="">Tous les navires</option>
                    </select>
                </div>
            </div>

            <div class="pax-inline">
                <div class="pax-box">
                    <div class="pax-box-label"><div class="pbl-main">Adultes</div><div class="pbl-sub">18 ans et plus</div></div>
                    <div class="pax-box-controls">
                        <button class="pax-btn" onclick="chgPax('a',-1)">âˆ’</button>
                        <span class="pax-val" id="aVal">2</span>
                        <button class="pax-btn" onclick="chgPax('a',1)">+</button>
                    </div>
                </div>
                <div class="pax-box">
                    <div class="pax-box-label"><div class="pbl-main">Jeunes</div><div class="pbl-sub">11 â€” 17 ans</div></div>
                    <div class="pax-box-controls">
                        <button class="pax-btn" onclick="chgPax('y',-1)">âˆ’</button>
                        <span class="pax-val" id="yVal">0</span>
                        <button class="pax-btn" onclick="chgPax('y',1)">+</button>
                    </div>
                </div>
                <div class="pax-box">
                    <div class="pax-box-label"><div class="pbl-main">Enfants</div><div class="pbl-sub">3 â€” 11 ans</div></div>
                    <div class="pax-box-controls">
                        <button class="pax-btn" onclick="chgPax('c',-1)">âˆ’</button>
                        <span class="pax-val" id="cVal">0</span>
                        <button class="pax-btn" onclick="chgPax('c',1)">+</button>
                    </div>
                </div>
                <div class="pax-box">
                    <div class="pax-box-label"><div class="pbl-main">Seniors</div><div class="pbl-sub">60 ans et plus</div></div>
                    <div class="pax-box-controls">
                        <button class="pax-btn" onclick="chgPax('s',-1)">âˆ’</button>
                        <span class="pax-val" id="sVal">0</span>
                        <button class="pax-btn" onclick="chgPax('s',1)">+</button>
                    </div>
                </div>
            </div>

            <button class="cta-search" id="searchBtn" disabled onclick="searchCruises()">
                <i class="fa-solid fa-magnifying-glass"></i> Rechercher
            </button>
        </div>
    </div>

    <!-- â•â•â•â•â•â•â•â• STEP 2 â€” ITINÃ‰RAIRES â•â•â•â•â•â•â•â• -->
    <div class="step-content" id="step2">
        <div class="glass-panel">
            <div class="results-toolbar">
                <span class="results-count" id="resultsCount"></span>
                <div class="sort-group">
                    <label>Trier par :</label>
                    <select id="sortSelect" onchange="sortResults()">
                        <option value="price-asc">Prix croissant</option>
                        <option value="price-desc">Prix dÃ©croissant</option>
                        <option value="nights-asc">DurÃ©e croissante</option>
                        <option value="nights-desc">DurÃ©e dÃ©croissante</option>
                    </select>
                </div>
            </div>
            <div id="cruiseResults"></div>
            <div class="nav-btns">
                <button class="nbtn nbtn-ghost" onclick="goToStep(1)"><i class="fa-solid fa-arrow-left"></i> Modifier la recherche</button>
                <button class="nbtn nbtn-primary" id="nextBtn2" disabled onclick="goToStep(3)">ExpÃ©rience & Cabine <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </div>

    <!-- â•â•â•â•â•â•â•â• STEP 3 â€” EXPERIENCE & CABIN â•â•â•â•â•â•â•â• -->
    <div class="step-content" id="step3">
        <div class="glass-panel">
            <div id="recapMini"></div>

            <h3 class="tier-heading"><i class="fa-solid fa-gem" style="color:#00a3ff;margin-right:8px"></i> Choisissez votre ExpÃ©rience</h3>
            <p class="tier-subtext">Chaque formule inclut diffÃ©rents niveaux de service Ã  bord</p>
            <div class="tier-grid" id="tierGrid"></div>

            <h3 class="cabin-heading"><i class="fa-solid fa-bed" style="color:#00a3ff;margin-right:8px"></i> Choisissez votre type de cabine</h3>
            <p class="cabin-subtext">SÃ©lectionnez le type d'hÃ©bergement qui vous convient</p>
            <div class="cabin-options" id="cabinOptions"></div>

            <div class="nav-btns">
                <button class="nbtn nbtn-ghost" onclick="goToStep(2)"><i class="fa-solid fa-arrow-left"></i> Retour</button>
                <button class="nbtn nbtn-primary" id="nextBtn3" disabled onclick="goToStep(4)">Passagers <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </div>

    <!-- â•â•â•â•â•â•â•â• STEP 4 â€” PASSENGERS â•â•â•â•â•â•â•â• -->
    <div class="step-content" id="step4">
        <div class="glass-panel">
            <h3 class="pax-heading"><i class="fa-solid fa-user-pen"></i> Informations des passagers</h3>
            <p class="pax-subtext">Renseignez les informations de chaque passager tels qu'inscrits sur leurs documents de voyage</p>
            <div id="passengerForms"></div>
            <div class="contact-block">
                <h3><i class="fa-solid fa-envelope"></i> CoordonnÃ©es de contact</h3>
                <div class="contact-row">
                    <input type="email" id="contactEmail" placeholder="Adresse e-mail" oninput="validatePax()">
                    <input type="tel" id="contactPhone" placeholder="NumÃ©ro de tÃ©lÃ©phone" oninput="validatePax()">
                </div>
            </div>
            <div class="nav-btns">
                <button class="nbtn nbtn-ghost" onclick="goToStep(3)"><i class="fa-solid fa-arrow-left"></i> Retour</button>
                <button class="nbtn nbtn-primary" id="nextBtn4" disabled onclick="goToStep(5)">RÃ©capitulatif <i class="fa-solid fa-arrow-right"></i></button>
            </div>
        </div>
    </div>

    <!-- â•â•â•â•â•â•â•â• STEP 5 â€” SUMMARY â•â•â•â•â•â•â•â• -->
    <div class="step-content" id="step5">
        <div class="glass-panel">
            <div id="summaryHero"></div>
            <div id="summaryExtras"></div>
            <div class="summary-grid" id="summaryGrid"></div>
            <div class="nav-btns" style="justify-content:center;margin-bottom:6px">
                <button class="nbtn nbtn-ghost" onclick="goToStep(4)"><i class="fa-solid fa-arrow-left"></i> Modifier</button>
            </div>
            <button class="confirm-btn" onclick="confirmBooking()"><i class="fa-solid fa-check-circle"></i> Confirmer et ajouter au panier</button>
        </div>
    </div>

</div><!-- /booking-container -->

<script>
/* â•â•â• Custom Select Dropdown Component â•â•â• */
class CustomSelect {
    constructor(el){
        if(el._cs) return;
        el._cs = this;
        this.sel = el;
        this.build();
        this.bind();
    }
    build(){
        this.wrap = document.createElement('div');
        this.wrap.className = 'custom-select';
        this.display = document.createElement('div');
        this.display.className = 'cs-display';
        this.display.tabIndex = 0;
        this.panel = document.createElement('div');
        this.panel.className = 'cs-panel';
        this.sel.parentNode.insertBefore(this.wrap, this.sel);
        this.wrap.appendChild(this.display);
        this.wrap.appendChild(this.panel);
        this.wrap.appendChild(this.sel);
        this.refresh();
    }
    refresh(){
        this.panel.innerHTML = '';
        Array.from(this.sel.children).forEach(child => {
            if(child.tagName === 'OPTGROUP'){
                const g = document.createElement('div');
                g.className = 'cs-group';
                g.textContent = child.label;
                this.panel.appendChild(g);
                Array.from(child.children).forEach(opt => this._addOpt(opt));
            } else if(child.tagName === 'OPTION'){
                this._addOpt(child);
            }
        });
        this._updateDisplay();
    }
    _addOpt(opt){
        const item = document.createElement('div');
        item.className = 'cs-option' + (opt.value === this.sel.value ? ' selected' : '');
        item.textContent = opt.textContent;
        item.dataset.value = opt.value;
        item.addEventListener('click', () => {
            this.sel.value = opt.value;
            this.sel.dispatchEvent(new Event('change',{bubbles:true}));
            this.sel.dispatchEvent(new Event('input',{bubbles:true}));
            this.panel.querySelectorAll('.cs-option').forEach(o => o.classList.remove('selected'));
            item.classList.add('selected');
            this._updateDisplay();
            this.close();
        });
        this.panel.appendChild(item);
    }
    _updateDisplay(){
        const opt = this.sel.selectedOptions[0];
        if(opt){
            this.display.textContent = opt.textContent;
            this.display.classList.toggle('placeholder', !opt.value);
        }
    }
    close(){ this.wrap.classList.remove('open'); }
    open(){ this.wrap.classList.add('open'); }
    toggle(){ this.wrap.classList.contains('open') ? this.close() : this.open(); }
    bind(){
        this.display.addEventListener('click', e => {
            e.stopPropagation();
            document.querySelectorAll('.custom-select.open').forEach(w => {
                if(w !== this.wrap) w.classList.remove('open');
            });
            this.toggle();
        });
        this.panel.addEventListener('click', e => e.stopPropagation());
        this.display.addEventListener('keydown', e => {
            if(e.key === 'Enter' || e.key === ' '){ e.preventDefault(); this.toggle(); }
            else if(e.key === 'Escape') this.close();
        });
    }
    static init(scope){
        (scope || document).querySelectorAll('select').forEach(sel => {
            if(!sel._cs) new CustomSelect(sel);
        });
    }
}
document.addEventListener('click', () => {
    document.querySelectorAll('.custom-select.open').forEach(w => w.classList.remove('open'));
});

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   DATA
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
const ZONES = [
    {id:'mediterranee', name:'MÃ©diterranÃ©e', sub:'Depuis 899 â‚¬', img:'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?q=80&w=400'},
    {id:'caraibes', name:'CaraÃ¯bes & Antilles', sub:'Depuis 1 099 â‚¬', img:'https://images.unsplash.com/photo-1543525238-54e3d131f7ca?q=80&w=400'},
    {id:'europe-nord', name:'Europe du Nord', sub:'Depuis 1 499 â‚¬', img:'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?q=80&w=400'},
    {id:'asie', name:'Asie & OcÃ©an Indien', sub:'Depuis 2 199 â‚¬', img:'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?q=80&w=400'},
    {id:'ameriques', name:'AmÃ©riques', sub:'Depuis 1 799 â‚¬', img:'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?q=80&w=400'},
    {id:'moyen-orient', name:'Moyen-Orient', sub:'Depuis 999 â‚¬', img:'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=400'},
    {id:'oceanie', name:'OcÃ©anie & Pacifique', sub:'Depuis 2 899 â‚¬', img:'https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=400'}
];

const CRUISES = [
    {
        id:'med-occ', name:'MÃ©diterranÃ©e Occidentale', zone:'mediterranee',
        ship:'Earth Voyager', capacity:3200, nights:7,
        img:'https://images.unsplash.com/photo-1548574505-5e239809ee19?q=80&w=1200',
        dates:['15 mars 2026','29 mars 2026','12 avr. 2026','26 avr. 2026','10 mai 2026','24 mai 2026','07 juin 2026','21 juin 2026'],
        ports:[
            {name:'Marseille',day:1,img:'https://images.unsplash.com/photo-1589810264340-0ce27bfbf751?q=80&w=200'},
            {name:'Barcelone',day:2,img:'https://images.unsplash.com/photo-1583422409516-2895a77efded?q=80&w=200'},
            {name:'Palma de Majorque',day:3,img:'https://images.unsplash.com/photo-1566438480900-0609be27a4be?q=80&w=200'},
            {name:'En mer',day:4,img:''},
            {name:'Rome / Civitavecchia',day:5,img:'https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=200'},
            {name:'Florence / Livourne',day:6,img:'https://images.unsplash.com/photo-1543429257-e9e4ce28fdf4?q=80&w=200'},
            {name:'GÃªnes',day:7,img:'https://images.unsplash.com/photo-1549144511-f099e773c147?q=80&w=200'},
            {name:'Marseille',day:8,img:'https://images.unsplash.com/photo-1589810264340-0ce27bfbf751?q=80&w=200'}
        ],
        basePrice:899
    },
    {
        id:'med-ori', name:'MÃ©diterranÃ©e Orientale', zone:'mediterranee',
        ship:'Earth Explorer', capacity:2800, nights:8,
        img:'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?q=80&w=1200',
        dates:['22 mars 2026','05 avr. 2026','19 avr. 2026','03 mai 2026','31 mai 2026','14 juin 2026','28 juin 2026'],
        ports:[
            {name:'Venise',day:1,img:'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'Santorin',day:3,img:'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?q=80&w=200'},
            {name:'Mykonos',day:4,img:'https://images.unsplash.com/photo-1601581875039-e899893d520c?q=80&w=200'},
            {name:'AthÃ¨nes / Le PirÃ©e',day:5,img:'https://images.unsplash.com/photo-1555993539-1732b0258235?q=80&w=200'},
            {name:'Dubrovnik',day:6,img:'https://images.unsplash.com/photo-1555990793-da11153b2473?q=80&w=200'},
            {name:'Kotor',day:7,img:'https://images.unsplash.com/photo-1590523278191-995cbcda646b?q=80&w=200'},
            {name:'Venise',day:8,img:'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?q=80&w=200'}
        ],
        basePrice:1099
    },
    {
        id:'iles-grec', name:'ÃŽles Grecques & Croatie', zone:'mediterranee',
        ship:'Earth Mythos', capacity:2200, nights:7,
        img:'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?q=80&w=1200',
        dates:['08 avr. 2026','22 avr. 2026','06 mai 2026','20 mai 2026','03 juin 2026','17 juin 2026'],
        ports:[
            {name:'AthÃ¨nes',day:1,img:'https://images.unsplash.com/photo-1555993539-1732b0258235?q=80&w=200'},
            {name:'Mykonos',day:2,img:'https://images.unsplash.com/photo-1601581875039-e899893d520c?q=80&w=200'},
            {name:'Rhodes',day:3,img:'https://images.unsplash.com/photo-1602343168117-bb8ffe3e2e9f?q=80&w=200'},
            {name:'CrÃ¨te / HÃ©raklion',day:4,img:'https://images.unsplash.com/photo-1560703650-ef3e0f254ae0?q=80&w=200'},
            {name:'En mer',day:5,img:''},
            {name:'Split',day:6,img:'https://images.unsplash.com/photo-1555990793-da11153b2473?q=80&w=200'},
            {name:'AthÃ¨nes',day:7,img:'https://images.unsplash.com/photo-1555993539-1732b0258235?q=80&w=200'}
        ],
        basePrice:949
    },
    {
        id:'carib-est', name:'CaraÃ¯bes de l\'Est', zone:'caraibes',
        ship:'Earth Paradise', capacity:3500, nights:10,
        img:'https://images.unsplash.com/photo-1543525238-54e3d131f7ca?q=80&w=1200',
        dates:['01 avr. 2026','15 avr. 2026','06 mai 2026','20 mai 2026','10 juin 2026'],
        ports:[
            {name:'Fort-de-France',day:1,img:'https://images.unsplash.com/photo-1544550581-5f7ceaf7f992?q=80&w=200'},
            {name:'Sainte-Lucie',day:2,img:'https://images.unsplash.com/photo-1530841377377-3ff06c0ca713?q=80&w=200'},
            {name:'Barbade',day:3,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'},
            {name:'En mer',day:4,img:''},
            {name:'St. Martin',day:5,img:'https://images.unsplash.com/photo-1548574505-5e239809ee19?q=80&w=200'},
            {name:'Antigua',day:6,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'},
            {name:'ÃŽles Vierges',day:7,img:'https://images.unsplash.com/photo-1519046904884-53103b34b206?q=80&w=200'},
            {name:'En mer',day:8,img:''},
            {name:'Pointe-Ã -Pitre',day:9,img:'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?q=80&w=200'},
            {name:'Fort-de-France',day:10,img:'https://images.unsplash.com/photo-1544550581-5f7ceaf7f992?q=80&w=200'}
        ],
        basePrice:1299
    },
    {
        id:'antilles-fr', name:'Antilles FranÃ§aises', zone:'caraibes',
        ship:'Earth Tropique', capacity:1800, nights:7,
        img:'https://images.unsplash.com/photo-1519046904884-53103b34b206?q=80&w=1200',
        dates:['08 mars 2026','22 mars 2026','05 avr. 2026','19 avr. 2026','03 mai 2026'],
        ports:[
            {name:'Pointe-Ã -Pitre',day:1,img:'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?q=80&w=200'},
            {name:'Dominique',day:2,img:'https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=200'},
            {name:'Martinique',day:3,img:'https://images.unsplash.com/photo-1544550581-5f7ceaf7f992?q=80&w=200'},
            {name:'Les Saintes',day:4,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'},
            {name:'En mer',day:5,img:''},
            {name:'Saint-BarthÃ©lemy',day:6,img:'https://images.unsplash.com/photo-1548574505-5e239809ee19?q=80&w=200'},
            {name:'Pointe-Ã -Pitre',day:7,img:'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?q=80&w=200'}
        ],
        basePrice:1099
    },
    {
        id:'fjords', name:'Fjords de NorvÃ¨ge', zone:'europe-nord',
        ship:'Earth Nordic', capacity:2200, nights:12,
        img:'https://images.unsplash.com/photo-1531366936337-7c912a4589a7?q=80&w=1200',
        dates:['15 mai 2026','29 mai 2026','12 juin 2026','26 juin 2026','10 juil. 2026','24 juil. 2026'],
        ports:[
            {name:'Southampton',day:1,img:'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'Bergen',day:3,img:'https://images.unsplash.com/photo-1441716844725-09cedc13a4e7?q=80&w=200'},
            {name:'Geirangerfjord',day:4,img:'https://images.unsplash.com/photo-1507272931001-fc06c17e4f43?q=80&w=200'},
            {name:'Ã…lesund',day:5,img:'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?q=80&w=200'},
            {name:'En mer',day:6,img:''},
            {name:'TromsÃ¸',day:7,img:'https://images.unsplash.com/photo-1507400492013-162706c8c05e?q=80&w=200'},
            {name:'En mer',day:8,img:''},
            {name:'Stavanger',day:9,img:'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=200'},
            {name:'En mer',day:10,img:''},
            {name:'En mer',day:11,img:''},
            {name:'Southampton',day:12,img:'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?q=80&w=200'}
        ],
        basePrice:1599
    },
    {
        id:'baltique', name:'Capitales de la Baltique', zone:'europe-nord',
        ship:'Earth Imperial', capacity:2600, nights:11,
        img:'https://images.unsplash.com/photo-1509023464722-18d996393ca8?q=80&w=1200',
        dates:['10 mai 2026','24 mai 2026','07 juin 2026','21 juin 2026','05 juil. 2026'],
        ports:[
            {name:'Copenhague',day:1,img:'https://images.unsplash.com/photo-1513622470522-26c3c8a854bc?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'Tallinn',day:3,img:'https://images.unsplash.com/photo-1565008576549-57569a49371d?q=80&w=200'},
            {name:'Saint-PÃ©tersbourg',day:4,img:'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?q=80&w=200'},
            {name:'Saint-PÃ©tersbourg',day:5,img:'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?q=80&w=200'},
            {name:'Helsinki',day:6,img:'https://images.unsplash.com/photo-1538332576228-eb5b4c4de6f5?q=80&w=200'},
            {name:'Stockholm',day:7,img:'https://images.unsplash.com/photo-1509356843151-3e7d96241e11?q=80&w=200'},
            {name:'Stockholm',day:8,img:'https://images.unsplash.com/photo-1509356843151-3e7d96241e11?q=80&w=200'},
            {name:'En mer',day:9,img:''},
            {name:'Berlin / WarnemÃ¼nde',day:10,img:'https://images.unsplash.com/photo-1560969184-10fe8719e047?q=80&w=200'},
            {name:'Copenhague',day:11,img:'https://images.unsplash.com/photo-1513622470522-26c3c8a854bc?q=80&w=200'}
        ],
        basePrice:1499
    },
    {
        id:'asie-se', name:'Merveilles d\'Asie du Sud-Est', zone:'asie',
        ship:'Earth Orient', capacity:2400, nights:14,
        img:'https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?q=80&w=1200',
        dates:['15 oct. 2026','29 oct. 2026','12 nov. 2026','26 nov. 2026','10 dÃ©c. 2026'],
        ports:[
            {name:'Singapour',day:1,img:'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'Kuala Lumpur',day:3,img:'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?q=80&w=200'},
            {name:'En mer',day:4,img:''},
            {name:'Bangkok',day:5,img:'https://images.unsplash.com/photo-1563492065599-3520f775eeed?q=80&w=200'},
            {name:'Bangkok',day:6,img:'https://images.unsplash.com/photo-1563492065599-3520f775eeed?q=80&w=200'},
            {name:'En mer',day:7,img:''},
            {name:'HÃ´ Chi Minh-Ville',day:8,img:'https://images.unsplash.com/photo-1583417319070-4a69db38a482?q=80&w=200'},
            {name:'HÃ´ Chi Minh-Ville',day:9,img:'https://images.unsplash.com/photo-1583417319070-4a69db38a482?q=80&w=200'},
            {name:'En mer',day:10,img:''},
            {name:'Hong Kong',day:11,img:'https://images.unsplash.com/photo-1536098561742-ca998e48cbcc?q=80&w=200'},
            {name:'Hong Kong',day:12,img:'https://images.unsplash.com/photo-1536098561742-ca998e48cbcc?q=80&w=200'},
            {name:'En mer',day:13,img:''},
            {name:'Singapour',day:14,img:'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?q=80&w=200'}
        ],
        basePrice:2199
    },
    {
        id:'emirats', name:'Ã‰mirats & Oman', zone:'moyen-orient',
        ship:'Earth Jewel', capacity:2800, nights:7,
        img:'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=1200',
        dates:['08 mars 2026','22 mars 2026','05 avr. 2026','19 avr. 2026','10 oct. 2026','24 oct. 2026','07 nov. 2026','21 nov. 2026'],
        ports:[
            {name:'DubaÃ¯',day:1,img:'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=200'},
            {name:'Abu Dhabi',day:2,img:'https://images.unsplash.com/photo-1556610961-2fecc5927173?q=80&w=200'},
            {name:'Sir Bani Yas',day:3,img:'https://images.unsplash.com/photo-1451337516015-6b6e9a44a8a3?q=80&w=200'},
            {name:'En mer',day:4,img:''},
            {name:'Mascate',day:5,img:'https://images.unsplash.com/photo-1547981609-4b6bfe67ca0b?q=80&w=200'},
            {name:'BahreÃ¯n',day:6,img:'https://images.unsplash.com/photo-1562602833-0f4ab2fc46e3?q=80&w=200'},
            {name:'DubaÃ¯',day:7,img:'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=200'}
        ],
        basePrice:999
    },
    {
        id:'transatl', name:'TraversÃ©e Transatlantique', zone:'ameriques',
        ship:'Earth Majestic', capacity:3000, nights:15,
        img:'https://images.unsplash.com/photo-1464037866556-6812c9d1c72e?q=80&w=1200',
        dates:['01 avr. 2026','15 oct. 2026','01 nov. 2026'],
        ports:[
            {name:'Marseille',day:1,img:'https://images.unsplash.com/photo-1589810264340-0ce27bfbf751?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'En mer',day:3,img:''},
            {name:'MadÃ¨re',day:4,img:'https://images.unsplash.com/photo-1555881400-74d7acaacd8b?q=80&w=200'},
            {name:'Tenerife',day:5,img:'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?q=80&w=200'},
            {name:'En mer',day:6,img:''},
            {name:'En mer',day:7,img:''},
            {name:'En mer',day:8,img:''},
            {name:'En mer',day:9,img:''},
            {name:'En mer',day:10,img:''},
            {name:'En mer',day:11,img:''},
            {name:'En mer',day:12,img:''},
            {name:'En mer',day:13,img:''},
            {name:'En mer',day:14,img:''},
            {name:'Miami',day:15,img:'https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?q=80&w=200'}
        ],
        basePrice:1799
    },
    {
        id:'alaska', name:'Alaska Sauvage', zone:'ameriques',
        ship:'Earth Frontier', capacity:2100, nights:14,
        img:'https://images.unsplash.com/photo-1507041957456-9c397ce39c97?q=80&w=1200',
        dates:['01 juin 2026','15 juin 2026','29 juin 2026','13 juil. 2026','27 juil. 2026','10 aoÃ»t 2026'],
        ports:[
            {name:'Vancouver',day:1,img:'https://images.unsplash.com/photo-1609825488888-3a766db05542?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'Ketchikan',day:3,img:'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=200'},
            {name:'Juneau',day:4,img:'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?q=80&w=200'},
            {name:'Skagway',day:5,img:'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?q=80&w=200'},
            {name:'Glacier Bay',day:6,img:'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?q=80&w=200'},
            {name:'En mer',day:7,img:''},
            {name:'Seward',day:8,img:'https://images.unsplash.com/photo-1504893524553-b855bce32c67?q=80&w=200'},
            {name:'En mer',day:9,img:''},
            {name:'En mer',day:10,img:''},
            {name:'En mer',day:11,img:''},
            {name:'En mer',day:12,img:''},
            {name:'En mer',day:13,img:''},
            {name:'Vancouver',day:14,img:'https://images.unsplash.com/photo-1609825488888-3a766db05542?q=80&w=200'}
        ],
        basePrice:2099
    },
    {
        id:'polynesie', name:'PolynÃ©sie FranÃ§aise', zone:'oceanie',
        ship:'Earth Dream', capacity:1200, nights:12,
        img:'https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=1200',
        dates:['15 sept. 2026','29 sept. 2026','13 oct. 2026','27 oct. 2026'],
        ports:[
            {name:'Tahiti / Papeete',day:1,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'},
            {name:'Moorea',day:2,img:'https://images.unsplash.com/photo-1559827260-dc66d52bef19?q=80&w=200'},
            {name:'En mer',day:3,img:''},
            {name:'Huahine',day:4,img:'https://images.unsplash.com/photo-1551244072-5d12893278ab?q=80&w=200'},
            {name:'Raiatea',day:5,img:'https://images.unsplash.com/photo-1519046904884-53103b34b206?q=80&w=200'},
            {name:'Bora Bora',day:6,img:'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=200'},
            {name:'Bora Bora',day:7,img:'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=200'},
            {name:'En mer',day:8,img:''},
            {name:'En mer',day:9,img:''},
            {name:'Rangiroa',day:10,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'},
            {name:'En mer',day:11,img:''},
            {name:'Tahiti / Papeete',day:12,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'}
        ],
        basePrice:2899
    },
    {
        id:'adriatique', name:'Adriatique & Balkans', zone:'mediterranee',
        ship:'Earth Horizon', capacity:2500, nights:9,
        img:'https://images.unsplash.com/photo-1549893074-4bc678117f45?q=80&w=1200',
        dates:['12 mai 2026','26 mai 2026','09 juin 2026','23 juin 2026','07 juil. 2026'],
        ports:[
            {name:'Venise',day:1,img:'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?q=80&w=200'},
            {name:'Split',day:2,img:'https://images.unsplash.com/photo-1555990793-da11153b2473?q=80&w=200'},
            {name:'Kotor',day:3,img:'https://images.unsplash.com/photo-1590523278191-995cbcda646b?q=80&w=200'},
            {name:'Dubrovnik',day:4,img:'https://images.unsplash.com/photo-1555990793-da11153b2473?q=80&w=200'},
            {name:'Corfou',day:5,img:'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?q=80&w=200'},
            {name:'En mer',day:6,img:''},
            {name:'Bari',day:7,img:'https://images.unsplash.com/photo-1473186578172-c141e6798cf4?q=80&w=200'},
            {name:'Zadar',day:8,img:'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?q=80&w=200'},
            {name:'Venise',day:9,img:'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?q=80&w=200'}
        ],
        basePrice:1199
    },
    {
        id:'canaries', name:'Canaries & MadÃ¨re', zone:'mediterranee',
        ship:'Earth Solaris', capacity:2900, nights:10,
        img:'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?q=80&w=1200',
        dates:['18 oct. 2026','01 nov. 2026','15 nov. 2026','29 nov. 2026'],
        ports:[
            {name:'Barcelone',day:1,img:'https://images.unsplash.com/photo-1583422409516-2895a77efded?q=80&w=200'},
            {name:'En mer',day:2,img:''},
            {name:'Casablanca',day:3,img:'https://images.unsplash.com/photo-1539650116574-75c0c6d4d4be?q=80&w=200'},
            {name:'Lanzarote',day:4,img:'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?q=80&w=200'},
            {name:'Tenerife',day:5,img:'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?q=80&w=200'},
            {name:'Gran Canaria',day:6,img:'https://images.unsplash.com/photo-1533107862482-0e6974b06ec4?q=80&w=200'},
            {name:'Funchal / MadÃ¨re',day:7,img:'https://images.unsplash.com/photo-1555881400-74d7acaacd8b?q=80&w=200'},
            {name:'En mer',day:8,img:''},
            {name:'Valence',day:9,img:'https://images.unsplash.com/photo-1505731132164-cca9e3f90b31?q=80&w=200'},
            {name:'Barcelone',day:10,img:'https://images.unsplash.com/photo-1583422409516-2895a77efded?q=80&w=200'}
        ],
        basePrice:1399
    },
    {
        id:'japon-coree', name:'Japon & CorÃ©e', zone:'asie',
        ship:'Earth Sakura', capacity:2300, nights:13,
        img:'https://images.unsplash.com/photo-1492571350019-22de08371fd3?q=80&w=1200',
        dates:['05 avr. 2026','19 avr. 2026','03 mai 2026','17 mai 2026','31 mai 2026'],
        ports:[
            {name:'Tokyo / Yokohama',day:1,img:'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?q=80&w=200'},
            {name:'Shimizu (Mont Fuji)',day:2,img:'https://images.unsplash.com/photo-1490806843957-31f4c9a91c65?q=80&w=200'},
            {name:'Osaka / Kyoto',day:3,img:'https://images.unsplash.com/photo-1492571350019-22de08371fd3?q=80&w=200'},
            {name:'Kagoshima',day:4,img:'https://images.unsplash.com/photo-1472396961693-142e6e269027?q=80&w=200'},
            {name:'Busan',day:5,img:'https://images.unsplash.com/photo-1538485399081-7c897f4f44b2?q=80&w=200'},
            {name:'Nagasaki',day:6,img:'https://images.unsplash.com/photo-1528360983277-13d401cdc186?q=80&w=200'},
            {name:'En mer',day:7,img:''},
            {name:'Kanazawa',day:8,img:'https://images.unsplash.com/photo-1503899036084-c55cdd92da26?q=80&w=200'},
            {name:'Akita',day:9,img:'https://images.unsplash.com/photo-1469474968028-56623f02e42e?q=80&w=200'},
            {name:'Hakodate',day:10,img:'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?q=80&w=200'},
            {name:'En mer',day:11,img:''},
            {name:'Tokyo / Yokohama',day:12,img:'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?q=80&w=200'},
            {name:'Tokyo / Yokohama',day:13,img:'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?q=80&w=200'}
        ],
        basePrice:2399
    },
    {
        id:'patagonie', name:'Patagonie & Cap Horn', zone:'ameriques',
        ship:'Earth Expedition', capacity:1700, nights:12,
        img:'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=1200',
        dates:['06 nov. 2026','20 nov. 2026','04 dÃ©c. 2026'],
        ports:[
            {name:'Buenos Aires',day:1,img:'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?q=80&w=200'},
            {name:'Montevideo',day:2,img:'https://images.unsplash.com/photo-1549294413-26f195200c16?q=80&w=200'},
            {name:'En mer',day:3,img:''},
            {name:'Puerto Madryn',day:4,img:'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=200'},
            {name:'UshuaÃ¯a',day:5,img:'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?q=80&w=200'},
            {name:'Cap Horn',day:6,img:'https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=200'},
            {name:'Punta Arenas',day:7,img:'https://images.unsplash.com/photo-1469474968028-56623f02e42e?q=80&w=200'},
            {name:'Canal Beagle',day:8,img:'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=200'},
            {name:'Port Stanley',day:9,img:'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=200'},
            {name:'En mer',day:10,img:''},
            {name:'En mer',day:11,img:''},
            {name:'Buenos Aires',day:12,img:'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?q=80&w=200'}
        ],
        basePrice:2599
    },
    {
        id:'mer-rouge', name:'Mer Rouge & Jordanie', zone:'moyen-orient',
        ship:'Earth Sirocco', capacity:2000, nights:8,
        img:'https://images.unsplash.com/photo-1539650116574-75c0c6d4d4be?q=80&w=1200',
        dates:['14 mars 2026','28 mars 2026','11 avr. 2026','25 avr. 2026','09 mai 2026'],
        ports:[
            {name:'Aqaba',day:1,img:'https://images.unsplash.com/photo-1562602833-0f4ab2fc46e3?q=80&w=200'},
            {name:'Sharm el-Sheikh',day:2,img:'https://images.unsplash.com/photo-1539650116574-75c0c6d4d4be?q=80&w=200'},
            {name:'Hurghada',day:3,img:'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=200'},
            {name:'Safaga / Louxor',day:4,img:'https://images.unsplash.com/photo-1539650116574-75c0c6d4d4be?q=80&w=200'},
            {name:'En mer',day:5,img:''},
            {name:'Djeddah',day:6,img:'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=200'},
            {name:'Neom',day:7,img:'https://images.unsplash.com/photo-1483729558449-99ef09a8c325?q=80&w=200'},
            {name:'Aqaba',day:8,img:'https://images.unsplash.com/photo-1562602833-0f4ab2fc46e3?q=80&w=200'}
        ],
        basePrice:1299
    }
];

/* Experience Tiers â€” like MSC Bella / Fantastica / Aurea / Yacht Club */
const TIERS = [
    {
        id:'essential', name:'Essentielle', sub:'L\'essentiel de la croisiÃ¨re',
        c1:'#2c3e50',c2:'#34495e', mult:1.0, best:false,
        features:[
            {text:'Pension complÃ¨te (buffet & restaurants)',ok:true},
            {text:'Divertissements Ã  bord',ok:true},
            {text:'Piscines & espaces dÃ©tente',ok:true},
            {text:'Choix de l\'horaire de dÃ®ner',ok:false},
            {text:'Boissons incluses aux repas',ok:false},
            {text:'Internet Wi-Fi',ok:false},
            {text:'AccÃ¨s spa & salle de sport',ok:false},
            {text:'Service de majordome',ok:false}
        ]
    },
    {
        id:'confort', name:'Confort', sub:'Plus de flexibilitÃ©',
        c1:'#0057b7',c2:'#00a3ff', mult:1.15, best:false,
        features:[
            {text:'Pension complÃ¨te (buffet & restaurants)',ok:true},
            {text:'Divertissements Ã  bord',ok:true},
            {text:'Piscines & espaces dÃ©tente',ok:true},
            {text:'Choix de l\'horaire de dÃ®ner',ok:true},
            {text:'Boissons incluses aux repas',ok:true},
            {text:'Internet Wi-Fi',ok:false},
            {text:'AccÃ¨s spa & salle de sport',ok:false},
            {text:'Service de majordome',ok:false}
        ]
    },
    {
        id:'premium', name:'Premium', sub:'Notre meilleur rapport qualitÃ©-prix',
        c1:'#c0392b',c2:'#e74c3c', mult:1.35, best:true,
        features:[
            {text:'Pension complÃ¨te (buffet & restaurants)',ok:true},
            {text:'Divertissements Ã  bord',ok:true},
            {text:'Piscines & espaces dÃ©tente',ok:true},
            {text:'Choix de l\'horaire de dÃ®ner',ok:true},
            {text:'Boissons incluses illimitÃ©es',ok:true},
            {text:'Internet Wi-Fi inclus',ok:true},
            {text:'AccÃ¨s spa & salle de sport',ok:true},
            {text:'Service de majordome',ok:false}
        ]
    },
    {
        id:'prestige', name:'Prestige Club', sub:'Le summum du luxe en mer',
        c1:'#8e6d2e',c2:'#d4a843', mult:1.85, best:false,
        features:[
            {text:'Pension complÃ¨te gastronomique',ok:true},
            {text:'Divertissements VIP & accÃ¨s privÃ©s',ok:true},
            {text:'Piscine & lounge privatifs',ok:true},
            {text:'Restaurant exclusif dÃ©diÃ©',ok:true},
            {text:'Boissons premium illimitÃ©es',ok:true},
            {text:'Internet Wi-Fi haut dÃ©bit',ok:true},
            {text:'Spa illimitÃ© & salle de sport privÃ©e',ok:true},
            {text:'Majordome personnel 24h/24',ok:true}
        ]
    }
];

const CABINS = [
    {id:'interieure',name:'IntÃ©rieure',icon:'ðŸ›ï¸',img:'https://images.unsplash.com/photo-1631048834949-1df85dc7b02f?q=80&w=400&auto=format&fit=crop',desc:'Cabine confortable, idÃ©ale pour les petits budgets.',mult:1.0},
    {id:'vue-mer',name:'Vue Mer',icon:'ðŸªŸ',img:'https://images.unsplash.com/photo-1656138897593-f0c41931cde0?q=80&w=400&auto=format&fit=crop',desc:'Vue sur l\'ocÃ©an Ã  travers un hublot panoramique.',mult:1.2},
    {id:'balcon',name:'Balcon',icon:'ðŸŒŠ',img:'https://images.unsplash.com/photo-1758723994038-3681bad2f259?q=80&w=400&auto=format&fit=crop',desc:'Votre balcon privÃ© face Ã  la mer.',mult:1.45},
    {id:'suite',name:'Suite',icon:'ðŸ‘‘',img:'https://images.unsplash.com/photo-1774423864869-702b21c2490a?q=80&w=400&auto=format&fit=crop',desc:'Espace luxueux avec salon sÃ©parÃ©.',mult:2.1}
];

const EXTRAS = [
    {id:'drinks',icon:'ðŸ·',name:'Pack Boissons Premium',desc:'Cocktails, vins & spiritueux inclus',price:39},
    {id:'wifi',icon:'ðŸ“¶',name:'Internet Haut DÃ©bit',desc:'Streaming & appels vidÃ©o illimitÃ©s',price:19},
    {id:'spa',icon:'ðŸ§–',name:'Pass Spa IllimitÃ©',desc:'AccÃ¨s sauna, hammam & jacuzzi',price:29},
    {id:'excursions',icon:'ðŸ—ºï¸',name:'Pack 3 Excursions',desc:'Visites guidÃ©es aux escales',price:149},
    {id:'photo',icon:'ðŸ“¸',name:'Pack Photos Souvenir',desc:'SÃ©ance photo pro + album digital',price:49},
    {id:'anniversary',icon:'ðŸŽ‚',name:'Pack CÃ©lÃ©bration',desc:'GÃ¢teau, champagne & dÃ©coration cabine',price:79}
];

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   STATE
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
let currentStep = 1;
let adults = 2, youth = 0, children = 0, seniors = 0;
let selectedZone = null;
let filteredCruises = [];
let selectedCruise = null;
let selectedDate = null;
let selectedTier = null;
let selectedCabin = null;
let selectedExtras = new Set();

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   INIT â€” Build destination tiles
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
(function init(){
    const container = document.getElementById('destTiles');
    ZONES.forEach(z => {
        container.innerHTML += `
        <div class="dest-tile" data-zone="${z.id}" onclick="pickZone('${z.id}')">
            <img src="${z.img}" alt="${z.name}" loading="lazy">
            <div class="tile-check"><i class="fa-solid fa-check"></i></div>
            <div class="tile-label"><h4>${z.name}</h4><span>${z.sub}</span></div>
        </div>`;
    });
    // Populate ship filter
    const ships = [...new Set(CRUISES.map(c=>c.ship))].sort();
    const sf = document.getElementById('shipFilter');
    ships.forEach(s => { sf.innerHTML += `<option value="${s}">${s}</option>`; });
    updatePaxBtns();
})();

CustomSelect.init();

function pickZone(id){
    selectedZone = id;
    document.querySelectorAll('.dest-tile').forEach(t => t.classList.toggle('selected', t.dataset.zone===id));
    // Change bg
    const z = ZONES.find(z=>z.id===id);
    if(z) document.getElementById('bgImage').style.backgroundImage = `url('${z.img.replace('w=400','w=1920')}')`;
    checkReady();
}

function checkReady(){
    const m = document.getElementById('monthDepart').value;
    document.getElementById('searchBtn').disabled = !(selectedZone && m);
}

/* Pax */
function chgPax(t,d){
    if(t==='a'){
        adults=Math.max(1,Math.min(9,adults+d));
        document.getElementById('aVal').textContent=adults;
    } else if(t==='y'){
        youth=Math.max(0,Math.min(9,youth+d));
        document.getElementById('yVal').textContent=youth;
    } else if(t==='c'){
        children=Math.max(0,Math.min(9,children+d));
        document.getElementById('cVal').textContent=children;
    } else {
        seniors=Math.max(0,Math.min(9,seniors+d));
        document.getElementById('sVal').textContent=seniors;
    }
    updatePaxBtns();
}
function updatePaxBtns(){
    const boxes=document.querySelectorAll('.pax-box');
    boxes[0].querySelectorAll('.pax-btn')[0].disabled=adults<=1;
    boxes[0].querySelectorAll('.pax-btn')[1].disabled=adults>=9;
    boxes[1].querySelectorAll('.pax-btn')[0].disabled=youth<=0;
    boxes[1].querySelectorAll('.pax-btn')[1].disabled=youth>=9;
    boxes[2].querySelectorAll('.pax-btn')[0].disabled=children<=0;
    boxes[2].querySelectorAll('.pax-btn')[1].disabled=children>=9;
    boxes[3].querySelectorAll('.pax-btn')[0].disabled=seniors<=0;
    boxes[3].querySelectorAll('.pax-btn')[1].disabled=seniors>=9;
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   SEARCH
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function searchCruises(){
    const dur = document.getElementById('duration').value;
    const ship = document.getElementById('shipFilter').value;
    goToStep(2);

    document.getElementById('cruiseResults').innerHTML = '<div class="loading-anim"><div class="spinner"></div><p>Recherche des itinÃ©raires...</p></div>';

    setTimeout(()=>{
        filteredCruises = CRUISES.filter(c=>{
            if(c.zone !== selectedZone) return false;
            if(dur==='short' && c.nights>5) return false;
            if(dur==='medium' && (c.nights<6||c.nights>9)) return false;
            if(dur==='long' && (c.nights<10||c.nights>14)) return false;
            if(dur==='grand' && c.nights<15) return false;
            if(ship && c.ship!==ship) return false;
            return true;
        });
        if(filteredCruises.length===0) filteredCruises = CRUISES.filter(c=>c.zone===selectedZone);
        selectedCruise = null; selectedDate = null;
        renderResults();
    }, 900);
}

function sortResults(){
    const val = document.getElementById('sortSelect').value;
    if(val==='price-asc') filteredCruises.sort((a,b)=>a.basePrice-b.basePrice);
    if(val==='price-desc') filteredCruises.sort((a,b)=>b.basePrice-a.basePrice);
    if(val==='nights-asc') filteredCruises.sort((a,b)=>a.nights-b.nights);
    if(val==='nights-desc') filteredCruises.sort((a,b)=>b.nights-a.nights);
    renderResults();
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   RENDER RESULTS â€” MSC card style with timeline
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function renderResults(){
    const c = document.getElementById('cruiseResults');
    document.getElementById('resultsCount').innerHTML = `<strong>${filteredCruises.length}</strong> itinÃ©raire${filteredCruises.length>1?'s':''} trouvÃ©${filteredCruises.length>1?'s':''}`;

    if(!filteredCruises.length){
        c.innerHTML='<p style="text-align:center;padding:40px;color:rgba(255,255,255,.4)">Aucun itinÃ©raire trouvÃ©. Modifiez vos critÃ¨res.</p>';
        return;
    }

    let html='';
    filteredCruises.forEach(cr=>{
        // Build timeline â€” only show ports (not consecutive "En mer"), limit to 5 visible
        let timelineHTML='';
        const realPorts = cr.ports.filter(p=>p.name!=='En mer');
        const MAX_VISIBLE = 5;
        let visiblePorts = realPorts;
        let hiddenCount = 0;
        if(realPorts.length > MAX_VISIBLE){
            visiblePorts = [...realPorts.slice(0,3), ...realPorts.slice(-2)];
            hiddenCount = realPorts.length - MAX_VISIBLE;
        }
        visiblePorts.forEach((p,i)=>{
            if(i>0) timelineHTML += '<div class="timeline-connector"></div>';
            // Insert "more" indicator after first 3 ports
            if(hiddenCount>0 && i===3){
                timelineHTML += '<div class="timeline-more"><div class="timeline-connector" style="width:14px;min-width:14px"></div><span>+${hiddenCount}</span><div class="port-name">escales</div></div><div class="timeline-connector"></div>'.replace('${hiddenCount}',hiddenCount);
            }
            const imgTag = p.img ? `<img class="port-img" src="${p.img}" alt="${p.name}" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22 viewBox=%220 0 40 40%22%3E%3Crect width=%2240%22 height=%2240%22 fill=%22%23111%22/%3E%3Ctext x=%2220%22 y=%2224%22 fill=%22%23fff%22 font-size=%2212%22 font-family=%22Arial,sans-serif%22 text-anchor=%22middle%22%3E?%3C/text%3E%3C/svg%3E';>` : '<div style="width:40px;height:40px;border-radius:8px;background:rgba(255,255,255,.06);margin-top:6px;display:flex;align-items:center;justify-content:center;font-size:.65rem;color:rgba(255,255,255,.2)"><i class="fa-solid fa-water"></i></div>';
            timelineHTML += `<div class="timeline-port"><div class="port-dot"></div>${imgTag}<div class="port-name">${p.name}</div></div>`;
        });

        // Date pills
        const dateHTML = cr.dates.map((d,i)=>
            `<div class="date-pill${i===0?' active':''}" onclick="event.stopPropagation();pickDate('${cr.id}','${d}',this)"><i class="fa-regular fa-calendar"></i> ${d}</div>`
        ).join('');

        html += `
        <div class="cruise-card" data-id="${cr.id}" onclick="selectCruise('${cr.id}')"
             onmouseenter="document.getElementById('bgImage').style.backgroundImage='url(\\'${cr.img}\\')'">
            <div class="card-badge-check"><i class="fa-solid fa-check"></i></div>
            <div class="card-img">
                <img src="${cr.img}" alt="${cr.name}" loading="lazy" onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22250%22 viewBox=%220 0 400 250%22%3E%3Crect width=%22400%22 height=%22250%22 fill=%23222/%3E%3Ctext x=%2220%22 y=%22135%22 fill=%22%23fff%22 font-size=%2224%22 font-family=%22Arial,sans-serif%22%3EImage%20indisponible%3C/text%3E%3C/svg%3E';">
                <div class="img-overlay"></div>
                <div class="ship-tag"><i class="fa-solid fa-ship"></i> ${cr.ship}</div>
                <div class="duration-tag"><i class="fa-solid fa-moon"></i> ${cr.nights} nuits / ${cr.nights+1} jours</div>
            </div>
            <div class="card-body">
                <div>
                    <div class="cruise-name">${cr.name}</div>
                    <div class="cruise-region">${cr.ship} â€¢ ${cr.capacity.toLocaleString('fr-FR')} passagers â€¢ ${realPorts.length} escales</div>
                </div>
                <div class="itinerary-timeline">${timelineHTML}</div>
                <div class="date-pills">${dateHTML}</div>
                <div class="card-price-zone">
                    <div>
                        <div class="price-label">Ã€ partir de</div>
                        <div class="price-amount">${cr.basePrice.toLocaleString('fr-FR')} â‚¬</div>
                        <div class="price-suffix">par personne</div>
                    </div>
                    <button class="select-btn" onclick="event.stopPropagation();selectCruise('${cr.id}')">SÃ©lectionner <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
        </div>`;
    });
    c.innerHTML = html;
    document.getElementById('nextBtn2').disabled = true;
}

function pickDate(cruiseId, date, el){
    const card = el.closest('.cruise-card');
    card.querySelectorAll('.date-pill').forEach(p=>p.classList.remove('active'));
    el.classList.add('active');
    // Store date for this cruise
    const cr = CRUISES.find(c=>c.id===cruiseId);
    if(cr) cr._selectedDate = date;
}

function selectCruise(id){
    document.querySelectorAll('.cruise-card').forEach(c=>c.classList.remove('selected'));
    const card = document.querySelector(`.cruise-card[data-id="${id}"]`);
    if(card) card.classList.add('selected');
    selectedCruise = CRUISES.find(c=>c.id===id);
    selectedDate = selectedCruise._selectedDate || selectedCruise.dates[0];
    document.getElementById('bgImage').style.backgroundImage = `url('${selectedCruise.img}')`;
    document.getElementById('nextBtn2').disabled = false;
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   RENDER STEP 3 â€” Experience Tiers + Cabin
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function renderStep3(){
    if(!selectedCruise) return;

    // Recap mini
    const realPorts = selectedCruise.ports.filter(p=>p.name!=='En mer');
    document.getElementById('recapMini').innerHTML = `
    <div class="recap-mini">
        <img src="${selectedCruise.img}" alt="">
        <div class="rm-info"><h4>${selectedCruise.name}</h4><p>${selectedCruise.ship} â€¢ ${selectedCruise.nights} nuits â€¢ ${realPorts.length} escales</p></div>
        <div class="rm-date"><i class="fa-regular fa-calendar" style="margin-right:6px"></i> ${selectedDate}</div>
    </div>`;

    // Tiers
    const tg = document.getElementById('tierGrid');
    let html='';
    TIERS.forEach(t=>{
        const price = Math.round(selectedCruise.basePrice * t.mult);
        const featHTML = t.features.map(f=>
            `<li class="${f.ok?'':'disabled'}"><i class="fa-solid fa-${f.ok?'check':'xmark'}"></i> ${f.text}</li>`
        ).join('');
        html += `
        <div class="tier-card" data-tier="${t.id}" onclick="selectTier('${t.id}')" style="--tier-c1:${t.c1};--tier-c2:${t.c2}">
            <div class="tier-header">
                ${t.best?'<div class="tier-best">Populaire</div>':''}
                <h4>${t.name}</h4><p>${t.sub}</p>
            </div>
            <div class="tier-body">
                <ul class="tier-features">${featHTML}</ul>
                <div class="tier-price"><div class="tp-label">dÃ¨s</div><div class="tp-amount">${price.toLocaleString('fr-FR')} â‚¬</div><div class="tp-label">/ personne</div></div>
            </div>
        </div>`;
    });
    tg.innerHTML = html;

    // Cabins
    const co = document.getElementById('cabinOptions');
    let chtml='';
    CABINS.forEach(cab=>{
        chtml += `
        <div class="cabin-opt" data-cab="${cab.id}" onclick="selectCab('${cab.id}')">
            <div class="sel-check"><i class="fa-solid fa-check"></i></div>
            <img class="cabin-opt-img" src="${cab.img}" alt="${cab.name}" loading="lazy">
            <div class="cabin-opt-body"><h5>${cab.icon} ${cab.name}</h5><p>${cab.desc}</p></div>
            <div class="cabin-opt-price" data-base="${cab.mult}">â€”</div>
        </div>`;
    });
    co.innerHTML = chtml;

    selectedTier = null; selectedCabin = null;
    document.getElementById('nextBtn3').disabled = true;
}

function selectTier(id){
    document.querySelectorAll('.tier-card').forEach(c=>c.classList.remove('selected'));
    document.querySelector(`.tier-card[data-tier="${id}"]`).classList.add('selected');
    selectedTier = TIERS.find(t=>t.id===id);
    updateCabinPrices();
    checkStep3();
}

function updateCabinPrices(){
    if(!selectedTier||!selectedCruise) return;
    document.querySelectorAll('.cabin-opt').forEach(el=>{
        const cabMult = parseFloat(el.querySelector('.cabin-opt-price').dataset.base);
        const price = Math.round(selectedCruise.basePrice * selectedTier.mult * cabMult);
        el.querySelector('.cabin-opt-price').textContent = price.toLocaleString('fr-FR') + ' â‚¬ / pers.';
    });
}

function selectCab(id){
    document.querySelectorAll('.cabin-opt').forEach(c=>c.classList.remove('selected'));
    document.querySelector(`.cabin-opt[data-cab="${id}"]`).classList.add('selected');
    selectedCabin = CABINS.find(c=>c.id===id);
    checkStep3();
}

function checkStep3(){
    document.getElementById('nextBtn3').disabled = !(selectedTier && selectedCabin);
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   PASSENGER FORMS
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function generatePaxForms(){
    const total = adults + youth + children + seniors;
    let html='';
    for(let i=0;i<total;i++){
        let category, badge, icon, numberOffset;
        if(i < adults){
            category = 'Adulte';
            badge = '18+ ans';
            icon = 'user';
            numberOffset = 0;
        } else if(i < adults + youth){
            category = 'Jeune';
            badge = '11-17 ans';
            icon = 'user';
            numberOffset = adults;
        } else if(i < adults + youth + children){
            category = 'Enfant';
            badge = '3-11 ans';
            icon = 'child';
            numberOffset = adults + youth;
        } else {
            category = 'Senior';
            badge = '60+ ans';
            icon = 'user';
            numberOffset = adults + youth + children;
        }
        const label = `${category} ${i-numberOffset+1}`;
        html += `
        <div class="pax-card">
            <h3><i class="fa-solid fa-${icon}"></i> Passager ${i+1} â€” ${label} <span class="badge">${badge}</span></h3>
            <div class="pax-form-row">
                <select class="pf-civ" oninput="validatePax()"><option value="">CivilitÃ©</option><option>M.</option><option>Mme</option></select>
                <input class="pf-fn" type="text" placeholder="PrÃ©nom" oninput="validatePax()">
                <input class="pf-ln" type="text" placeholder="Nom" oninput="validatePax()">
                <input class="pf-dob" type="date" title="Date de naissance" oninput="validatePax()">
                <select class="pf-nat" oninput="validatePax()"><option value="">NationalitÃ©</option><option value="FR">FranÃ§aise</option><option value="BE">Belge</option><option value="CH">Suisse</option><option value="CA">Canadienne</option><option value="OTHER">Autre</option></select>
            </div>
        </div>`;
    }
    document.getElementById('passengerForms').innerHTML = html;
    CustomSelect.init(document.getElementById('passengerForms'));
}

function validatePax(){
    const civs = document.querySelectorAll('.pf-civ');
    const fns = document.querySelectorAll('.pf-fn');
    const lns = document.querySelectorAll('.pf-ln');
    const dobs = document.querySelectorAll('.pf-dob');
    const nats = document.querySelectorAll('.pf-nat');
    const em = document.getElementById('contactEmail').value.trim();
    const ph = document.getElementById('contactPhone').value.trim();
    let ok = em.length > 3 && ph.length > 5;
    civs.forEach((c,i)=>{
        if(!c.value||!fns[i].value.trim()||!lns[i].value.trim()||!dobs[i].value||!nats[i].value) ok=false;
    });
    document.getElementById('nextBtn4').disabled = !ok;
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   BUILD SUMMARY
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function buildSummary(){
    if(!selectedCruise||!selectedTier||!selectedCabin) return;

    const port = document.getElementById('portDepart').selectedOptions[0].text;
    const pricePerAdult = Math.round(selectedCruise.basePrice * selectedTier.mult * selectedCabin.mult);
    const pricePerYouth = Math.round(pricePerAdult * 0.85);
    const pricePerChild = Math.round(pricePerAdult * 0.7);
    const pricePerSenior = Math.round(pricePerAdult * 0.8);
    const realPorts = selectedCruise.ports.filter(p=>p.name!=='En mer');

    // Hero
    document.getElementById('summaryHero').innerHTML = `
    <div class="summary-hero">
        <img src="${selectedCruise.img}" alt="${selectedCruise.name}">
        <div class="sh-info"><h2>${selectedCruise.name}</h2><p>${selectedCruise.ship} â€¢ ${selectedDate} â€¢ ${selectedCruise.nights} nuits</p></div>
    </div>`;

    // Extras
    let extHTML = `<h3 class="extras-heading"><i class="fa-solid fa-gift"></i> AmÃ©liorez votre voyage</h3><div class="extras-grid">`;
    EXTRAS.forEach(ex=>{
        extHTML += `
        <div class="extra-card${selectedExtras.has(ex.id)?' selected':''}" onclick="toggleExtra('${ex.id}')">
            <div class="ex-icon">${ex.icon}</div>
            <div class="ex-name">${ex.name}</div>
            <div class="ex-desc">${ex.desc}</div>
            <div class="ex-price">+${ex.price} â‚¬ <span style="font-size:.68rem;font-weight:400;color:rgba(255,255,255,.35)">/ pers.</span></div>
        </div>`;
    });
    extHTML += '</div>';
    document.getElementById('summaryExtras').innerHTML = extHTML;

    // Grid blocks
    let gridHTML = '';

    // Itinerary block
    const escHTML = realPorts.map(p=>`<div class="sum-escale"><img src="${p.img}" alt="${p.name}"> ${p.name}</div>`).join('');
    gridHTML += `<div class="sum-block">
        <h4><i class="fa-solid fa-route"></i> ItinÃ©raire</h4>
        <div class="sum-row"><span class="sl">Navire</span><span class="sv">${selectedCruise.ship}</span></div>
        <div class="sum-row"><span class="sl">DÃ©part</span><span class="sv">${port} â€” ${selectedDate}</span></div>
        <div class="sum-row"><span class="sl">DurÃ©e</span><span class="sv">${selectedCruise.nights} nuits / ${selectedCruise.nights+1} jours</span></div>
        <div class="sum-row"><span class="sl">Escales</span><span class="sv">${realPorts.length} ports</span></div>
        <div class="sum-escales" style="margin-top:10px">${escHTML}</div>
    </div>`;

    // Experience & Cabin block
    gridHTML += `<div class="sum-block">
        <h4><i class="fa-solid fa-gem"></i> ExpÃ©rience & Cabine</h4>
        <div class="sum-row"><span class="sl">Formule</span><span class="sv">${selectedTier.name}</span></div>
        <div class="sum-row"><span class="sl">Cabine</span><span class="sv">${selectedCabin.icon} ${selectedCabin.name}</span></div>
        <div class="sum-row"><span class="sl">Inclus</span><span class="sv">${selectedTier.features.filter(f=>f.ok).length} services</span></div>
    </div>`;

    // Passengers block
    const civs = document.querySelectorAll('.pf-civ');
    const fns = document.querySelectorAll('.pf-fn');
    const lns = document.querySelectorAll('.pf-ln');
    let paxHTML = '<h4><i class="fa-solid fa-users"></i> Passagers</h4>';
    civs.forEach((c,i)=>{
        let category, icon;
        if(i < adults){
            category = 'Adulte';
            icon = 'user';
        } else if(i < adults + youth){
            category = 'Jeune';
            icon = 'user';
        } else if(i < adults + youth + children){
            category = 'Enfant';
            icon = 'child';
        } else {
            category = 'Senior';
            icon = 'user';
        }
        paxHTML += `<div class="sum-pax"><i class="fa-solid fa-${icon}"></i> ${c.value} ${fns[i].value} ${lns[i].value} <span class="sp-badge">${category}</span></div>`;
    });
    gridHTML += `<div class="sum-block">${paxHTML}</div>`;

    // Price block
    let extrasTotal = 0;
    const paxCount = adults + youth + children + seniors;
    selectedExtras.forEach(eid=>{
        const ex = EXTRAS.find(e=>e.id===eid);
        if(ex) extrasTotal += ex.price * paxCount;
    });

    let priceHTML = '<h4><i class="fa-solid fa-receipt"></i> DÃ©tail du prix</h4><div class="price-summary">';
    priceHTML += `<div class="ps-row"><span>${adults} adulte${adults>1?'s':''} Ã— ${pricePerAdult.toLocaleString('fr-FR')} â‚¬</span><span>${(adults*pricePerAdult).toLocaleString('fr-FR')} â‚¬</span></div>`;
    if(youth>0){
        priceHTML += `<div class="ps-row"><span>${youth} jeune${youth>1?'s':''} Ã— ${pricePerYouth.toLocaleString('fr-FR')} â‚¬ (âˆ’15%)</span><span>${(youth*pricePerYouth).toLocaleString('fr-FR')} â‚¬</span></div>`;
    }
    if(children>0){
        priceHTML += `<div class="ps-row"><span>${children} enfant${children>1?'s':''} Ã— ${pricePerChild.toLocaleString('fr-FR')} â‚¬ (âˆ’30%)</span><span>${(children*pricePerChild).toLocaleString('fr-FR')} â‚¬</span></div>`;
    }
    if(seniors>0){
        priceHTML += `<div class="ps-row"><span>${seniors} senior${seniors>1?'s':''} Ã— ${pricePerSenior.toLocaleString('fr-FR')} â‚¬ (âˆ’20%)</span><span>${(seniors*pricePerSenior).toLocaleString('fr-FR')} â‚¬</span></div>`;
    }
    if(extrasTotal>0){
        priceHTML += `<div class="ps-row"><span>Extras (${selectedExtras.size} option${selectedExtras.size>1?'s':''})</span><span>+${extrasTotal.toLocaleString('fr-FR')} â‚¬</span></div>`;
    }
    const total = adults*pricePerAdult + youth*pricePerYouth + children*pricePerChild + seniors*pricePerSenior + extrasTotal;
    priceHTML += `<div class="ps-row total"><span>Total</span><span class="psv">${total.toLocaleString('fr-FR')} â‚¬</span></div></div>`;
    gridHTML += `<div class="sum-block">${priceHTML}</div>`;

    document.getElementById('summaryGrid').innerHTML = gridHTML;
}

function toggleExtra(id){
    if(selectedExtras.has(id)) selectedExtras.delete(id); else selectedExtras.add(id);
    buildSummary();
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   NAVIGATION
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function goToStep(n){
    document.querySelectorAll('.step').forEach((s,i)=>{
        s.classList.remove('active','completed');
        if(i+1 < n) s.classList.add('completed');
        if(i+1 === n) s.classList.add('active');
    });
    for(let i=1;i<=5;i++){
        const el = document.getElementById('step'+i);
        el.classList.toggle('active', i===n);
    }
    currentStep = n;
    if(n===3) renderStep3();
    if(n===4) generatePaxForms();
    if(n===5) buildSummary();
    window.scrollTo({top:0,behavior:'smooth'});
}

/* â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•
   CONFIRM BOOKING
â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• */
function confirmBooking(){
    if(!selectedCruise||!selectedTier||!selectedCabin) return;

    const pricePerAdult = Math.round(selectedCruise.basePrice * selectedTier.mult * selectedCabin.mult);
    const pricePerYouth = Math.round(pricePerAdult * 0.85);
    const pricePerChild = Math.round(pricePerAdult * 0.7);
    const pricePerSenior = Math.round(pricePerAdult * 0.8);
    let extrasTotal = 0;
    const paxCount = adults + youth + children + seniors;
    selectedExtras.forEach(eid=>{const ex=EXTRAS.find(e=>e.id===eid);if(ex) extrasTotal+=ex.price*paxCount;});
    const total = adults*pricePerAdult + youth*pricePerYouth + children*pricePerChild + seniors*pricePerSenior + extrasTotal;
    const port = document.getElementById('portDepart').selectedOptions[0].text;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'ajouter_panier.php';

    const fields = {
        'id': 'cruise_'+selectedCruise.id+'_'+Date.now(),
        'nom': `CroisiÃ¨re ${selectedCruise.name}`,
        'prix': total,
        'img': selectedCruise.img.replace('w=1200','w=300'),
        'type_voyage': `${selectedTier.name} â€” ${selectedCabin.name} â€” ${selectedCruise.ship}`,
        'ville_depart': port,
        'date_depart': selectedDate + ' â€¢ ' + selectedCruise.nights + ' nuits',
        'quantite': 1
    };

    for(const [k,v] of Object.entries(fields)){
        const inp = document.createElement('input');
        inp.type='hidden';inp.name=k;inp.value=v;
        form.appendChild(inp);
    }
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php include 'chatbot_widget.php'; ?>
<script src="js/responsive-nav.js" defer></script>
</body>
</html>

