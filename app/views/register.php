<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <div class="auth-logo">🔄</div>
                        <h2 class="auth-title">Takalo-Takalo</h2>
                        <p class="auth-subtitle">Créez votre compte</p>
                    </div>
                    
                    <form method="POST" action="/register">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom complet" required>
                            <label for="nom">👤 Nom complet</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                            <label for="email">📧 Email</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required minlength="4">
                            <label for="password">🔒 Mot de passe</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirmer" required>
                            <label for="confirm_password">🔒 Confirmer le mot de passe</label>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 btn-custom mb-3">
                            Créer mon compte
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="mb-0">Vous avez déjà un compte ? 
                            <a href="/login" class="link-custom">Se connecter</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>