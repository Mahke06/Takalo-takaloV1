<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <div class="auth-logo">🔄</div>
                        <h2 class="auth-title">Takalo-Takalo</h2>
                        <p class="auth-subtitle">Connectez-vous à votre compte</p>
                    </div>
                    
                    <form method="POST" action="/login">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                            <label for="email">📧 Email</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                            <label for="password">🔒 Mot de passe</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 btn-custom mb-3">
                            Se connecter
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="mb-0">Pas encore de compte ? 
                            <a href="/register" class="link-custom">Créer un compte</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>