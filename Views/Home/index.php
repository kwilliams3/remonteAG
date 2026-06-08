<?php
use Core\Model\App;
use Core\Model\Session;

$auth = App::getDBAuth();
$session = Session::getInstance();

// Récupération de l'utilisateur si connecté
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
?>

<style>
:root { 
    --primary:#4361ee; 
    --primary-light:#e8edff; 
    --primary-dark:#3a56d4; 
    --secondary:#3a0ca3; 
    --success:#2ecc71; 
    --success-light:#d5f5e3; 
    --warning:#f39c12; 
    --warning-light:#fef5e7; 
    --danger:#e74c3c; 
    --danger-light:#fdedec; 
    --info:#3498db; 
    --info-light:#e8f4fc; 
    --dark:#2c3e50; 
    --gray:#6c757d; 
    --gray-light:#f8f9fa; 
    --gray-border:#e9ecef; 
    --radius:12px; 
    --shadow:0 4px 12px rgba(0,0,0,0.08); 
    --shadow-hover:0 8px 24px rgba(0,0,0,0.12); 
}

body {
    background: white;  /* Fond blanc pur */
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    margin: 0;
    padding: 20px;
}

.login-container-modern {
    width: 100%;
    max-width: 600px;  /* Encore plus large */
    margin: 0 auto;
}

.login-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);  /* Ombre plus douce */
    overflow: hidden;
    animation: slideUp 0.5s ease;
    border: 1px solid #f0f0f0;  /* Bordure très légère */
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-header {
    background: linear-gradient(135deg, var(--dark), var(--primary-dark));
    padding: 45px 40px;
    text-align: center;
    color: white;
    border-bottom: 4px solid var(--warning);
}

.login-header h1 {
    margin: 0;
    font-size: 36px;
    font-weight: 700;
    letter-spacing: -0.5px;
}

.login-header h1 .red {
    color: #ff6b6b;
}

.login-header h1 .white {
    color: white;
}

.login-header h4 {
    margin: 15px 0 0;
    font-size: 16px;
    opacity: 0.9;
    font-weight: 400;
    color: var(--gray-light);
}

.login-header i {
    font-size: 48px;
    margin-bottom: 15px;
    color: var(--warning);
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.login-body {
    padding: 45px 40px;
    background: white;
}

.login-title {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--dark);
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--gray-border);
}

.login-title i {
    color: var(--warning);
    font-size: 26px;
}

.form-group-modern {
    margin-bottom: 30px;
}

.form-group-modern label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--dark);
    font-size: 15px;
}

.form-group-modern label i {
    margin-right: 10px;
    color: var(--primary);
    width: 20px;
}

.input-group-modern {
    position: relative;
    display: flex;
    align-items: center;
}

.input-group-modern i {
    position: absolute;
    left: 20px;
    color: var(--gray);
    font-size: 20px;
    z-index: 1;
}

.input-group-modern .form-control-modern {
    width: 100%;
    padding: 18px 20px 18px 55px;
    border: 2px solid var(--gray-border);
    border-radius: 16px;
    font-size: 17px;
    transition: all 0.3s ease;
    background: white;
}

.input-group-modern .form-control-modern:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 4px rgba(67,97,238,0.1);
}

.input-group-modern .form-control-modern:hover {
    border-color: var(--info);
}

.btn-modern {
    padding: 18px 36px;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 17px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-modern-primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    box-shadow: 0 4px 15px rgba(67,97,238,0.3);
}

.btn-modern-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(67,97,238,0.4);
}

.btn-modern-secondary {
    background: var(--gray-light);
    color: var(--dark);
    border: 1px solid var(--gray-border);
}

.btn-modern-secondary:hover {
    background: #e9ecef;
}

.btn-modern-danger {
    background: linear-gradient(135deg, var(--danger), #c0392b);
    color: white;
}

.btn-modern-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231,76,60,0.3);
}

.btn-modern-block {
    width: 100%;
}

.login-footer {
    padding: 25px 40px;
    background: #fafafa;
    border-top: 1px solid var(--gray-border);
    text-align: center;
    color: var(--gray);
    font-size: 14px;
}

.login-footer a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.login-footer a:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.alert-message {
    background: var(--danger-light);
    border-left: 4px solid var(--danger);
    color: #c0392b;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 30px;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.alert-message i {
    font-size: 22px;
    color: var(--danger);
}

.alert-message.success {
    background: var(--success-light);
    border-left-color: var(--success);
    color: #13863c;
}

.alert-message.success i {
    color: var(--success);
}

/* Loader moderne */
.modern-loader {
    text-align: center;
    padding: 25px;
}

.modern-loader i {
    font-size: 45px;
    color: var(--primary);
    animation: spin 1s linear infinite;
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}

.modern-loader p {
    margin-top: 15px;
    color: var(--gray);
    font-size: 15px;
}

/* Modal moderne */
.modal.modern-modal .modal-content {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
}

.modern-modal .modal-header {
    background: linear-gradient(135deg, var(--dark), var(--primary-dark));
    padding: 25px 30px;
    border: none;
}

.modern-modal .modal-header .modal-title {
    color: white;
    font-weight: 600;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.modern-modal .modal-header .modal-title i {
    color: var(--warning);
    font-size: 22px;
}

.modern-modal .modal-header .close {
    color: white;
    opacity: 0.8;
    width: 36px;
    height: 36px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    font-size: 20px;
}

.modern-modal .modal-header .close:hover {
    opacity: 1;
    background: rgba(255,255,255,0.2);
}

.modern-modal .modal-body {
    padding: 30px;
    background: white;
}

.modern-modal .modal-footer {
    padding: 25px 30px;
    background: #fafafa;
    border-top: 1px solid var(--gray-border);
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

/* Responsive */
@media (max-width: 768px) {
    .login-container-modern {
        max-width: 100%;
    }
}

@media (max-width: 576px) {
    .login-header {
        padding: 35px 25px;
    }
    
    .login-header h1 {
        font-size: 32px;
    }
    
    .login-header i {
        font-size: 42px;
    }
    
    .login-body {
        padding: 35px 25px;
    }
    
    .login-footer {
        padding: 20px 25px;
    }
    
    .btn-modern {
        padding: 16px 28px;
        font-size: 16px;
    }
    
    .modal-dialog {
        margin: 10px !important;
    }
    
    .modern-modal .modal-footer {
        flex-direction: column;
    }
    
    .modern-modal .modal-footer .btn-modern {
        width: 100%;
    }
}
</style>

<div class="login-container-modern">
    <div class="login-card">
        <!-- Header avec icône animée -->
        <div class="login-header">
            <i class="fa fa-car"></i>
            <h1>
                <span class="red">REMONTE</span>
                <span class="white">AGENCES</span>
            </h1>
            <h4>© SOREPCO Entreprise</h4>
        </div>

        <!-- Corps du formulaire -->
        <div class="login-body">
            <div class="login-title">
                <span>Connexion à votre espace</span>
            </div>

            <!-- Message d'alerte caché par défaut -->
            <div class="alert-message hidden" id="login-message">
                <i class="fa fa-exclamation-circle"></i>
                <span class="message-text"></span>
            </div>

            <form action="<?= App::url('ajax.home.loginUser')?>" method="post" id="form-LoginUserConnect" class="form-Connection">
                <div class="form-group-modern">
                    <label>
                        <i class="fa fa-user"></i>
                        Identifiant
                    </label>
                    <div class="input-group-modern">
                        <input type="text" class="form-control-modern" id="login" name="login" placeholder="Entrez votre identifiant" required>
                    </div>
                </div>

                <div class="form-group-modern">
                    <label>
                        <i class="fa fa-lock"></i>
                        Mot de passe
                    </label>
                    <div class="input-group-modern">
                        <input type="password" class="form-control-modern" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-group-modern connect">
                    <button type="submit" class="btn-modern btn-modern-primary btn-modern-block">
                        <i class="fa fa-key"></i>
                        Connexion
                    </button>
                </div>

                <div class="modern-loader loader hidden">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p>Connexion en cours...</p>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <i class="fa fa-shield"></i>
            Espace sécurisé • Version 2.0
        </div>
    </div>
</div>

<!-- MODAL CODE VALIDATION -->
<div id="modalCodeValidation" class="modal fade modern-modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-shield"></i>
                    Validation du code
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert-message hidden" id="code-message">
                    <i class="fa fa-exclamation-circle"></i>
                    <span class="messageCode"></span>
                </div>

                <form action="<?= App::url('ajax.home.validationCode') ?>" method="POST" id="form-validationCode">
                    <input type="hidden" class="idClient1" id="idClient" />
                    
                    <div class="form-group-modern">
                        <label>
                            <i class="fa fa-lock"></i>
                            Code de validation
                        </label>
                        <div class="input-group-modern">
                            <i class="fa fa-lock"></i>
                            <input type="text" class="form-control-modern" id="code" name="code" placeholder="Entrez le code de validation" />
                        </div>
                    </div>

                    <div class="form-group-modern codeUser">
                        <button type="submit" class="btn-modern btn-modern-primary btn-modern-block">
                            <i class="fa fa-check"></i>
                            Valider le code
                        </button>
                    </div>

                    <div class="modern-loader loaderCode hidden">
                        <i class="fa fa-spinner fa-spin"></i>
                        <p>Vérification en cours...</p>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL RÉINITIALISATION MOT DE PASSE -->
<div id="modalResetPass" class="modal fade modern-modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fa fa-rotate-left"></i>
                    Réinitialisation du mot de passe
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert-message hidden" id="reset-message">
                    <i class="fa fa-exclamation-circle"></i>
                    <span class="messageReset"></span>
                </div>

                <form action="<?= App::url('ajax.home.resetPass') ?>" method="POST" id="form-resetPass">
                    <input type="hidden" class="idClient1" id="idClient1" />
                    
                    <div class="form-group-modern">
                        <label>
                            <i class="fa fa-lock"></i>
                            Nouveau mot de passe
                        </label>
                        <div class="input-group-modern">
                            <i class="fa fa-lock"></i>
                            <input type="password" class="form-control-modern" id="passwordReset" name="passwordReset" placeholder="Entrez le nouveau mot de passe" />
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label>
                            <i class="fa fa-check-circle"></i>
                            Confirmer le mot de passe
                        </label>
                        <div class="input-group-modern">
                            <i class="fa fa-lock"></i>
                            <input type="password" class="form-control-modern" id="confirmReset" name="confirmReset" placeholder="Confirmez le mot de passe" />
                        </div>
                    </div>

                    <div class="form-group-modern codeReset">
                        <button type="submit" class="btn-modern btn-modern-primary btn-modern-block">
                            <i class="fa fa-save"></i>
                            Réinitialiser
                        </button>
                    </div>

                    <div class="modern-loader loaderReset hidden">
                        <i class="fa fa-spinner fa-spin"></i>
                        <p>Traitement en cours...</p>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modern btn-modern-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i>
                    Fermer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Gestion de la connexion
    $('#form-LoginUserConnect').submit(function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = form.serialize();
        var loader = $('.loader');
        var connectBtn = $('.connect');
        var messageDiv = $('#login-message');
        var messageText = messageDiv.find('.message-text');
        
        connectBtn.addClass('hidden');
        loader.removeClass('hidden');
        messageDiv.addClass('hidden');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                loader.addClass('hidden');
                connectBtn.removeClass('hidden');
                
                if (response.success) {
                    // Redirection vers la page d'accueil
                    window.location.href = response.redirect || '<?= App::url('home.index') ?>';
                } else {
                    messageText.text(response.message || 'Identifiant ou mot de passe incorrect');
                    messageDiv.removeClass('hidden');
                }
            },
            error: function() {
                loader.addClass('hidden');
                connectBtn.removeClass('hidden');
                messageText.text('Erreur de communication avec le serveur');
                messageDiv.removeClass('hidden');
            }
        });
    });
    
    // Gestion de la validation du code
    $('#form-validationCode').submit(function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = form.serialize();
        var loader = $('.loaderCode');
        var validateBtn = $('.codeUser');
        var messageDiv = $('#code-message');
        var messageText = messageDiv.find('.messageCode');
        
        validateBtn.addClass('hidden');
        loader.removeClass('hidden');
        messageDiv.addClass('hidden');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                loader.addClass('hidden');
                validateBtn.removeClass('hidden');
                
                if (response.success) {
                    messageText.text('Code validé avec succès');
                    messageDiv.removeClass('hidden').addClass('success');
                    setTimeout(function() {
                        $('#modalCodeValidation').modal('hide');
                    }, 1500);
                } else {
                    messageText.text(response.message || 'Code invalide');
                    messageDiv.removeClass('hidden');
                }
            },
            error: function() {
                loader.addClass('hidden');
                validateBtn.removeClass('hidden');
                messageText.text('Erreur de communication');
                messageDiv.removeClass('hidden');
            }
        });
    });
    
    // Gestion de la réinitialisation du mot de passe
    $('#form-resetPass').submit(function(e) {
        e.preventDefault();
        
        var password = $('#passwordReset').val();
        var confirm = $('#confirmReset').val();
        var messageDiv = $('#reset-message');
        var messageText = messageDiv.find('.messageReset');
        
        if (password !== confirm) {
            messageText.text('Les mots de passe ne correspondent pas');
            messageDiv.removeClass('hidden');
            return;
        }
        
        if (password.length < 6) {
            messageText.text('Le mot de passe doit contenir au moins 6 caractères');
            messageDiv.removeClass('hidden');
            return;
        }
        
        var form = $(this);
        var formData = form.serialize();
        var loader = $('.loaderReset');
        var resetBtn = $('.codeReset');
        
        resetBtn.addClass('hidden');
        loader.removeClass('hidden');
        messageDiv.addClass('hidden');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                loader.addClass('hidden');
                resetBtn.removeClass('hidden');
                
                if (response.success) {
                    messageText.text('Mot de passe réinitialisé avec succès');
                    messageDiv.removeClass('hidden').addClass('success');
                    setTimeout(function() {
                        $('#modalResetPass').modal('hide');
                    }, 1500);
                } else {
                    messageText.text(response.message || 'Erreur lors de la réinitialisation');
                    messageDiv.removeClass('hidden');
                }
            },
            error: function() {
                loader.addClass('hidden');
                resetBtn.removeClass('hidden');
                messageText.text('Erreur de communication');
                messageDiv.removeClass('hidden');
            }
        });
    });
    
    // Animation des inputs
    $('.form-control-modern').focus(function() {
        $(this).closest('.input-group-modern').find('i').css('color', 'var(--primary)');
    }).blur(function() {
        $(this).closest('.input-group-modern').find('i').css('color', 'var(--gray)');
    });
});
</script>