<!-- View: portfolio.php — Page Réalisations -->
<div class="section-padding">
    <div class="page-header">
        <h1>Réalisations</h1>
        <p>Mes réalisations et projets</p>
    </div>

    <!-- RGPD Disclaimer -->
    <div class="rgpd-notice" style="background:rgba(255,255,255,0.05);border-left:4px solid #f39c12;padding:20px;border-radius:8px;margin-bottom:40px;display:flex;gap:15px;align-items:flex-start;">
        <i class="fa-solid fa-triangle-exclamation" style="color:#f39c12;font-size:1.5rem;margin-top:2px;"></i>
        <div>
            <h3 style="margin-bottom:8px;font-size:1.1rem;color:#fff;">Note importante - Données & Confidentialité (RGPD)</h3>
            <p style="font-size:0.95rem;line-height:1.6;color:#ccc;margin:0;">
                Les projets présentés ci-dessous sont des démonstrations techniques. Bien que les fonctionnalités d'enregistrement soient actives, 
                <strong>les données saisies sont stockées uniquement à des fins de test et ne sont jamais exploitées</strong>. 
                Pour tester les formulaires, je vous invite à ne pas utiliser vos véritables informations personnelles (noms, emails, téléphones fictifs recommandés).
            </p>
        </div>
    </div>

    <div class="projects-grid">
        <!-- Portfolio de compétences -->
        <div class="project-card">
            <div class="project-image">
                <div class="app-mockup mockup-portfolio">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">swannphibel.dev</div>
                    </div>
                    <div class="mockup-body" style="padding: 0;">
                        <img src="img/screenshot_portfolio.jpg" alt="Portfolio Swann Phibel" class="project-screenshot">
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">HTML</span><span class="pill">CSS</span></div>
                <h3>Portfolio de compétences</h3>
                <p>Portfolio présentant mon parcours professionnel avec mes compétences et projets réalisés durant ma formation.</p>
                <a href="<?= url('portfolio') ?>" class="btn-text" data-project="Portfolio">Voir le projet <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
        </div>

        <!-- Earth Travel -->
        <div class="project-card reverse">
            <div class="project-image">
                <div class="app-mockup mockup-earth">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">earth-travel.com</div>
                    </div>
                    <div class="mockup-body" style="padding: 0;">
                        <img src="img/screenshot_earth_travel.jpg" alt="Earth Travel" class="project-screenshot">
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">PHP</span><span class="pill">MySQL</span><span class="pill">Design</span></div>
                <h3>Earth Travel</h3>
                <p>Plateforme de voyage immersive avec chatbot assistant (Eve), système de réservation dynamique et interface minimaliste haut de gamme.</p>
                <a href="projet%20voyage/projet%20voyage/index.php" class="btn-text" data-project="Earth Travel">Voir le site <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                <a href="https://github.com/swn2gpe/earth-travel" target="_blank" class="btn-text" style="opacity:0.6;">GitHub <i class="fa-brands fa-github"></i></a>
            </div>
        </div>

        <!-- Gestion de Service -->
        <div class="project-card">
            <div class="project-image">
                <div class="app-mockup mockup-gestion">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">gestion-service.app</div>
                    </div>
                    <div class="mockup-body" style="background: #f8f9fa; display: flex;">
                        <div class="mockup-sidebar">
                            <div style="width: 18px; height: 18px; background: linear-gradient(135deg, #ff5e62, #ff9966); border-radius: 5px; margin-bottom: 12px;"></div>
                            <div class="sidebar-item active"><i class="fa-solid fa-house" style="font-size:0.45rem;"></i></div>
                            <div class="sidebar-item"><i class="fa-solid fa-users" style="font-size:0.45rem;"></i></div>
                            <div class="sidebar-item"><i class="fa-solid fa-chart-bar" style="font-size:0.45rem;"></i></div>
                            <div class="sidebar-item"><i class="fa-solid fa-gear" style="font-size:0.45rem;"></i></div>
                        </div>
                        <div style="flex: 1; padding: 10px 12px; overflow: hidden;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <div style="font-size: 0.7rem; font-weight: 700; color: #333;">Employés</div>
                                <div style="font-size: 0.45rem; background: linear-gradient(135deg, #ff5e62, #ff9966); color: white; padding: 3px 8px; border-radius: 4px; font-weight: 600;">+ Ajouter</div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px; margin-bottom: 10px;">
                                <div class="stat-card-mini"><div style="font-size: 0.85rem; font-weight: 700; color: #ff5e62;">24</div><div style="font-size: 0.4rem; color: #999;">Employés</div></div>
                                <div class="stat-card-mini"><div style="font-size: 0.85rem; font-weight: 700; color: #4CAF50;">5</div><div style="font-size: 0.4rem; color: #999;">Services</div></div>
                                <div class="stat-card-mini"><div style="font-size: 0.85rem; font-weight: 700; color: #2196F3;">3</div><div style="font-size: 0.4rem; color: #999;">En congé</div></div>
                            </div>
                            <div class="mockup-table">
                                <div class="table-row header-row"><span>Nom</span><span>Service</span><span>Statut</span></div>
                                <div class="table-row"><span>Dupont J.</span><span>IT</span><span class="status-badge green">Actif</span></div>
                                <div class="table-row"><span>Martin L.</span><span>RH</span><span class="status-badge green">Actif</span></div>
                                <div class="table-row"><span>Leroy K.</span><span>Compta</span><span class="status-badge orange">Congé</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">PHP</span><span class="pill">MySQL</span><span class="pill">Gestion</span></div>
                <h3>Gestion d'Employés</h3>
                <p>Application de gestion de personnel avec fonctionnalités administratives pour le suivi des employés et la gestion des services.</p>
                <a href="GestionService/gestion_service.php" class="btn-text" data-project="Gestion d'Employés">Voir l'application <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                <a href="https://github.com/swn2gpe/gestion-service" target="_blank" class="btn-text" style="opacity:0.6;">GitHub <i class="fa-brands fa-github"></i></a>
            </div>
        </div>

        <!-- Voiti Nèf -->
        <div class="project-card reverse">
            <div class="project-image">
                <div class="app-mockup mockup-voitinef">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">voiti-nef.gp</div>
                    </div>
                    <div class="mockup-body" style="background: linear-gradient(180deg, #0a0a0a 0%, #1a1a2e 100%);">
                        <div class="mockup-nav-dark">
                            <span style="color: #e63946; font-weight: 700; font-size: 0.6rem;">🚗 VOITI NÈF</span>
                            <div class="mockup-nav-links"><span>Accueil</span><span style="color:#e63946;">Collection</span><span>Panier</span></div>
                        </div>
                        <div style="padding: 10px 14px;">
                            <div style="background: linear-gradient(135deg, rgba(230,57,70,0.2), rgba(230,57,70,0.05)); border: 1px solid rgba(230,57,70,0.2); border-radius: 10px; padding: 14px; text-align: center; margin-bottom: 10px;">
                                <div style="font-size: 1.2rem; margin-bottom: 4px;">🚗</div>
                                <div style="font-size: 0.7rem; font-weight: 600; color: white;">Voitures d'occasion</div>
                                <div style="font-size: 0.5rem; color: rgba(255,255,255,0.5); margin-top: 2px;">Qualité & Confiance</div>
                            </div>
                            <div style="display: flex; gap: 6px;">
                                <div style="flex: 1; background: rgba(255,255,255,0.06); border-radius: 8px; padding: 8px; border: 1px solid rgba(255,255,255,0.08);">
                                    <div style="height: 30px; background: linear-gradient(135deg, #e63946, #ff6b6b); border-radius: 5px; margin-bottom: 5px;"></div>
                                    <div style="height: 5px; background: rgba(255,255,255,0.15); border-radius: 3px; width: 60%;"></div>
                                    <div style="height: 4px; background: #e63946; border-radius: 3px; width: 35%; margin-top: 4px;"></div>
                                </div>
                                <div style="flex: 1; background: rgba(255,255,255,0.06); border-radius: 8px; padding: 8px; border: 1px solid rgba(255,255,255,0.08);">
                                    <div style="height: 30px; background: linear-gradient(135deg, #457b9d, #1d3557); border-radius: 5px; margin-bottom: 5px;"></div>
                                    <div style="height: 5px; background: rgba(255,255,255,0.15); border-radius: 3px; width: 50%;"></div>
                                    <div style="height: 4px; background: #457b9d; border-radius: 3px; width: 25%; margin-top: 4px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">HTML</span><span class="pill">CSS</span><span class="pill">JavaScript</span></div>
                <h3>Voiti Nèf</h3>
                <p>Site e-commerce de vente de voitures d'occasion avec système de panier, collection dynamique, paiement et page agence.</p>
                <a href="New%20Voiti%20N%C3%A8f/index.html" class="btn-text" data-project="Voiti Nèf">Voir le site <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                <a href="https://github.com/swn2gpe/voiti-nef" target="_blank" class="btn-text" style="opacity:0.6;">GitHub <i class="fa-brands fa-github"></i></a>
            </div>
        </div>

        <!-- Mindforge -->
        <div class="project-card reverse">
            <div class="project-image">
                <div class="app-mockup mockup-mindforge">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">mindforge.app</div>
                    </div>
                    <div class="mockup-body" style="background: linear-gradient(180deg, #0f0c29 0%, #1a1040 100%);">
                        <div class="mockup-nav-dark">
                            <span style="color: #a78bfa; font-weight: 700; font-size: 0.6rem;">⚡ MINDFORGE</span>
                            <div class="mockup-nav-links"><span style="color:#a78bfa;">Flashcards</span><span>Quiz</span><span>MindMap</span></div>
                        </div>
                        <div style="padding: 10px 14px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 8px;">
                                <div style="background: rgba(167,139,250,0.12); border: 1px solid rgba(167,139,250,0.25); border-radius: 10px; padding: 10px;">
                                    <div style="font-size: 0.9rem; margin-bottom: 4px;">🧠</div>
                                    <div style="font-size: 0.45rem; font-weight: 700; color: #a78bfa;">Flashcards</div>
                                    <div style="font-size: 0.35rem; color: rgba(255,255,255,0.4); margin-top: 2px;">24 cartes</div>
                                </div>
                                <div style="background: rgba(99,102,241,0.12); border: 1px solid rgba(99,102,241,0.25); border-radius: 10px; padding: 10px;">
                                    <div style="font-size: 0.9rem; margin-bottom: 4px;">🗺️</div>
                                    <div style="font-size: 0.45rem; font-weight: 700; color: #818cf8;">Mind Maps</div>
                                    <div style="font-size: 0.35rem; color: rgba(255,255,255,0.4); margin-top: 2px;">5 cartes</div>
                                </div>
                            </div>
                            <div style="background: rgba(255,255,255,0.04); border: 1px solid rgba(167,139,250,0.15); border-radius: 8px; padding: 8px;">
                                <div style="font-size: 0.4rem; color: rgba(255,255,255,0.5); margin-bottom: 5px;">Score du quiz</div>
                                <div style="height: 4px; background: rgba(255,255,255,0.08); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: 74%; background: linear-gradient(90deg, #a78bfa, #6366f1); border-radius: 3px;"></div>
                                </div>
                                <div style="font-size: 0.4rem; color: #a78bfa; text-align: right; margin-top: 3px;">74%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">Angular</span><span class="pill">TypeScript</span><span class="pill">PWA</span></div>
                <h3>Mindforge</h3>
                <p>Application Angular de génération de quiz avec intelligence artificielle, incluant flashcards et cartes mentales.</p>
                <a href="https://mindforge-zcog.onrender.com" target="_blank" class="btn-text" data-project="Mindforge">Voir le site <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                <a href="https://github.com/swn2gpe/mindforge" target="_blank" class="btn-text" style="opacity:0.6;">GitHub <i class="fa-brands fa-github"></i></a>
            </div>
        </div>

        <!-- Tropikwaffle -->
        <div class="project-card">
            <div class="project-image">
                <div class="app-mockup mockup-tropikwaffle">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">tropikwaffle.fr</div>
                    </div>
                    <div class="mockup-body" style="background: linear-gradient(180deg, #1a0a00 0%, #2d1200 100%);">
                        <div class="mockup-nav-dark">
                            <span style="color: #fb923c; font-weight: 700; font-size: 0.6rem;">🧇 TROPIKWAFFLE</span>
                            <div class="mockup-nav-links"><span>Menu</span><span style="color:#fb923c;">Commander</span><span>Panier</span></div>
                        </div>
                        <div style="padding: 10px 14px;">
                            <div style="background: linear-gradient(135deg, rgba(251,146,60,0.2), rgba(251,191,36,0.1)); border: 1px solid rgba(251,146,60,0.25); border-radius: 10px; padding: 10px; text-align: center; margin-bottom: 8px;">
                                <div style="font-size: 1.1rem; margin-bottom: 3px;">🧇🌴</div>
                                <div style="font-size: 0.6rem; font-weight: 700; color: #fb923c;">Waffles tropicaux</div>
                                <div style="font-size: 0.38rem; color: rgba(255,255,255,0.45); margin-top: 2px;">Saveurs des Antilles</div>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <div style="background: rgba(255,255,255,0.04); border-radius: 7px; padding: 6px 8px; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgba(251,146,60,0.1);">
                                    <span style="font-size: 0.4rem; color: rgba(255,255,255,0.7);">🌺 Waffle Mangue</span>
                                    <span style="font-size: 0.4rem; color: #fb923c; font-weight: 700;">4.50€</span>
                                </div>
                                <div style="background: rgba(255,255,255,0.04); border-radius: 7px; padding: 6px 8px; display: flex; justify-content: space-between; align-items: center; border: 1px solid rgba(251,146,60,0.1);">
                                    <span style="font-size: 0.4rem; color: rgba(255,255,255,0.7);">🥥 Waffle Coco</span>
                                    <span style="font-size: 0.4rem; color: #fb923c; font-weight: 700;">4.00€</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">Symfony</span><span class="pill">PHP</span><span class="pill">MySQL</span></div>
                <h3>Tropikwaffle</h3>
                <p>Application de commande en ligne développée avec Symfony pour une enseigne de waffles aux saveurs tropicales antillaises.</p>
                <a href="https://github.com/swn2gpe/tropikwaffle" target="_blank" class="btn-text">GitHub <i class="fa-brands fa-github"></i></a>
            </div>
        </div>

        <!-- Ti Kalandriyé -->
        <div class="project-card">
            <div class="project-image">
                <div class="app-mockup mockup-kalandriye">
                    <div class="mockup-bar">
                        <div class="mockup-dots"><span></span><span></span><span></span></div>
                        <div class="mockup-url">ti-kalandriye.alwaysdata.net</div>
                    </div>
                    <div class="mockup-body" style="background: #f2f2f7;">
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #fff; border-bottom: 1px solid #e5e5ea;">
                            <span style="font-size: 0.55rem; font-weight: 700; color: #6366f1;">📅 Kalandriyé</span>
                            <div style="display: flex; gap: 4px;">
                                <span style="font-size: 0.35rem; color: #8e8e93;">KR</span>
                                <span style="font-size: 0.35rem; color: #6366f1;">FR</span>
                            </div>
                        </div>
                        <div style="padding: 8px 10px;">
                            <div style="background: #fff; border-radius: 10px; padding: 8px; margin-bottom: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                                <div style="font-size: 0.5rem; font-weight: 700; color: #1c1c1e; margin-bottom: 6px; text-align: center;">Févryé 2026</div>
                                <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 1px; text-align: center;">
                                    <span style="font-size: 0.28rem; color: #8e8e93;">L</span><span style="font-size: 0.28rem; color: #8e8e93;">M</span><span style="font-size: 0.28rem; color: #8e8e93;">M</span><span style="font-size: 0.28rem; color: #8e8e93;">J</span><span style="font-size: 0.28rem; color: #8e8e93;">V</span><span style="font-size: 0.28rem; color: #8e8e93;">S</span><span style="font-size: 0.28rem; color: #ff3b30;">D</span>
                                    <span style="font-size: 0.32rem; color: #1c1c1e;">2</span><span style="font-size: 0.32rem; color: #1c1c1e;">3</span><span style="font-size: 0.32rem; color: #1c1c1e;">4</span><span style="font-size: 0.32rem; color: #1c1c1e;">5</span><span style="font-size: 0.32rem; color: #1c1c1e;">6</span><span style="font-size: 0.32rem; color: #8e8e93;">7</span><span style="font-size: 0.32rem; color: #ff3b30;">8</span>
                                    <span style="font-size: 0.32rem; color: #1c1c1e;">9</span><span style="font-size: 0.32rem; color: #1c1c1e;">10</span><span style="font-size: 0.32rem; color: #1c1c1e;">11</span><span style="font-size: 0.32rem; color: #1c1c1e;">12</span><span style="font-size: 0.32rem; color: #1c1c1e;">13</span><span style="font-size: 0.32rem; color: #8e8e93;">14</span><span style="font-size: 0.32rem; color: #ff3b30;">15</span>
                                </div>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                <div style="background: #fff; border-radius: 8px; padding: 6px 8px; display: flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                                    <div style="width: 3px; height: 20px; border-radius: 2px; background: #6366f1;"></div>
                                    <div><div style="font-size: 0.4rem; font-weight: 600; color: #1c1c1e;">Reyinyon</div><div style="font-size: 0.3rem; color: #8e8e93;">10:00 — 11:00</div></div>
                                </div>
                                <div style="background: #fff; border-radius: 8px; padding: 6px 8px; display: flex; align-items: center; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.04);">
                                    <div style="width: 3px; height: 20px; border-radius: 2px; background: #34c759;"></div>
                                    <div><div style="font-size: 0.4rem; font-weight: 600; color: #1c1c1e;">Espò</div><div style="font-size: 0.3rem; color: #8e8e93;">14:00 — 15:30</div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="project-info">
                <div class="tags"><span class="pill">JavaScript</span><span class="pill">PHP</span><span class="pill">PWA</span><span class="pill">Créole</span></div>
                <h3>Ti Kalandriyé</h3>
                <p>Application web progressive (PWA) de calendrier en créole avec authentification, gestion d'événements, catégories, météo intégrée et interface iOS-inspired.</p>
                <a href="https://ti-kalandriye.alwaysdata.net" target="_blank" class="btn-text" data-project="Ti Kalandriyé">Voir l'application <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
        </div>
    </div>

    <div class="center" style="margin-top: 80px;">
        <a href="<?= url('contact') ?>" class="btn btn-primary">Travaillons ensemble</a>
    </div>
</div>
