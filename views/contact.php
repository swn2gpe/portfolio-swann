<!-- View: contact.php — Page Contact -->
<div class="section-padding">
    <div class="contact-section" style="margin: 60px auto;">
        <div class="contact-header">
            <h2>Contactez <span class="gradient-text">Moi!</span></h2>
            <p>Prêt à collaborer ? Remplissez le formulaire ci-dessous et je vous répondrai sous 24h.</p>                                                            
        </div>

        <?php if (isset($status) && $status === 'success'): ?>
            <div class="alert alert-success">
                Votre message a bien été envoyé ! Je vous répondrai rapidement.
            </div>
        <?php endif; ?>

        <?php if (isset($status) && $status === 'error'): ?>
            <div class="alert alert-error">
                <?= isset($msg) ? htmlspecialchars($msg) : "Une erreur est survenue lors de l'envoi." ?>
            </div>
        <?php endif; ?>

        <form class="contact-form" action="<?= url('contact') ?>" method="POST" id="contactForm">
            <?php
                if (!isset($_SESSION['csrf_token'])) {
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }
            ?>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
            <!-- Honeypot anti-bot (champ invisible) -->
            <div style="position:absolute;left:-9999px;" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-group-row">
                <div class="form-group">
                    <label for="name">Nom *</label>
                    <input type="text" id="name" name="name" placeholder="Votre nom" required
                           pattern="[a-zA-ZÀ-ÿ\s\-']{2,50}" title="Lettres uniquement, entre 2 et 50 caractères" maxlength="50">
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required
                           pattern="[a-zA-ZÀ-ÿ\s\-']{2,50}" title="Lettres uniquement, entre 2 et 50 caractères" maxlength="50">
                </div>
            </div>

            <div class="form-group-row">
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" required maxlength="100">
                </div>
            </div>

            <div class="form-group full-width" style="margin-bottom: 24px;">
                <label for="message">Message *</label>
                <textarea id="message" name="message" rows="5" placeholder="Parlez-moi de votre projet..." required
                          minlength="10" maxlength="2000"></textarea>
                <small style="color:var(--text-muted);font-size:0.8rem;"><span id="charCount">0</span>/2000 caractères</small>
            </div>

            <div class="form-group full-width">
                <label>Qu'avez-vous en tête ?</label>
                <div class="pills-selection">
                    <input type="checkbox" id="tag-site" name="interest[]" value="Site Web"><label for="tag-site">Site Web</label>
                    <input type="checkbox" id="tag-app" name="interest[]" value="Application Mobile"><label for="tag-app">Application Mobile</label>
                    <input type="checkbox" id="tag-brand" name="interest[]" value="Branding"><label for="tag-brand">Branding</label>
                    <input type="checkbox" id="tag-dev" name="interest[]" value="Développement"><label for="tag-dev">Développement</label>
                    <input type="checkbox" id="tag-other" name="interest[]" value="Autre"><label for="tag-other">Autre</label>
                </div>
            </div>

            <div class="form-action">
                <button type="submit" class="btn btn-primary submit-btn">Envoyer mon message <i class="fa-solid fa-paper-plane"></i></button>
                <p class="form-note"><i class="fa-regular fa-clock"></i> Réponse garantie sous 24 heures.</p>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactForm');
            const message = document.getElementById('message');
            const charCount = document.getElementById('charCount');
            const nameRegex = /^[a-zA-ZÀ-ÿ\s\-']{2,50}$/;

            // Compteur de caractères en temps réel
            message.addEventListener('input', function() {
                charCount.textContent = this.value.length;
                charCount.style.color = this.value.length > 1900 ? '#FF0055' : '';
            });

            // Validation JS avant envoi
            form.addEventListener('submit', function(e) {
                const name = document.getElementById('name').value.trim();
                const prenom = document.getElementById('prenom').value.trim();
                const email = document.getElementById('email').value.trim();
                const msg = message.value.trim();

                if (!nameRegex.test(name)) {
                    e.preventDefault();
                    alert('Le nom ne doit contenir que des lettres (2 à 50 caractères).');
                    return;
                }
                if (!nameRegex.test(prenom)) {
                    e.preventDefault();
                    alert('Le prénom ne doit contenir que des lettres (2 à 50 caractères).');
                    return;
                }
                if (msg.length < 10) {
                    e.preventDefault();
                    alert('Le message doit contenir au moins 10 caractères.');
                    return;
                }
            });
        });
        </script>

        <div class="center" style="margin-top: 60px;">
            <p style="color:var(--text-muted);">Ou contactez-moi directement :</p>
            <a href="mailto:swannphibel9@gmail.com" style="font-size: 1.5rem; font-weight: 700; color: white; margin-top: 10px; display:block;">swannphibel9@gmail.com</a>
        </div>
    </div>
</div>
