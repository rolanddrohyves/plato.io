<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription - Platô.io</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .register-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
        }
        .input-field {
            padding-left: 40px;
        }
        .input-field:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }
        .input-error {
            border-color: #EF4444 !important;
        }
        .input-error:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.3) !important;
        }
        .password-strength {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gradient min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white/20 backdrop-blur-sm rounded-full p-4 mb-4">
                <i class="fas fa-laptop text-4xl text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">Platô.io</h1>
            <p class="text-white/80 mt-2">Gestion multi-plateforme</p>
        </div>
        
        <!-- Carte d'inscription -->
        <div class="register-card rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Créer un compte</h2>
            <p class="text-gray-500 text-sm mb-6">Rejoignez Platô.io gratuitement</p>
            
            <!-- Messages d'erreur -->
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle mt-0.5 mr-2"></i>
                        <div>
                            <p class="font-semibold mb-1">Erreur(s) de validation :</p>
                            <ul class="list-disc list-inside text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            
            <!-- Formulaire -->
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Nom complet -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-user mr-1"></i> Nom complet <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="input-icon">
                            <i class="fas fa-user"></i>
                        </span>
                        <input 
                            id="name" 
                            type="text" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('name') input-error @enderror"
                            placeholder="Jean Dupont"
                            required
                            autofocus
                        >
                    </div>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-envelope mr-1"></i> Adresse email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="input-icon">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('email') input-error @enderror"
                            placeholder="exemple@email.com"
                            required
                        >
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Téléphone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-phone mr-1"></i> Téléphone
                    </label>
                    <div class="relative">
                        <span class="input-icon">
                            <i class="fas fa-phone"></i>
                        </span>
                        <input 
                            id="phone" 
                            type="tel" 
                            name="phone" 
                            value="{{ old('phone') }}"
                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                            placeholder="01 23 45 67 89"
                        >
                    </div>
                </div>
                
                <!-- Mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-lock mr-1"></i> Mot de passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="input-icon">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input 
                            id="password" 
                            type="password" 
                            name="password"
                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition @error('password') input-error @enderror"
                            placeholder="Min. 8 caractères"
                            required
                            minlength="8"
                        >
                        <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </button>
                    </div>
                    <div class="mt-2">
                        <div class="password-strength bg-gray-200" id="password-strength"></div>
                        <p class="text-xs text-gray-500 mt-1" id="password-text">Min. 8 caractères</p>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Confirmation mot de passe -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-check-circle mr-1"></i> Confirmer le mot de passe <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="input-icon">
                            <i class="fas fa-check-circle"></i>
                        </span>
                        <input 
                            id="password_confirmation" 
                            type="password" 
                            name="password_confirmation"
                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                            placeholder="Confirmez votre mot de passe"
                            required
                            minlength="8"
                        >
                    </div>
                </div>
                
                <!-- Conditions d'utilisation -->
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input 
                            id="terms" 
                            type="checkbox" 
                            name="terms" 
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            required
                        >
                    </div>
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        J'accepte les 
                        <a href="#" class="text-indigo-600 hover:text-indigo-800 hover:underline">conditions générales</a>
                        et la 
                        <a href="#" class="text-indigo-600 hover:text-indigo-800 hover:underline">politique de confidentialité</a>
                        <span class="text-red-500">*</span>
                    </label>
                </div>
                
                <!-- Bouton d'inscription -->
                <button 
                    type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 ease-in-out transform hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    <i class="fas fa-user-plus mr-2"></i> S'inscrire
                </button>
            </form>
            
            <!-- Séparateur -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">déjà inscrit ?</span>
                </div>
            </div>
            
            <!-- Lien de connexion -->
            <p class="text-center">
                <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:text-indigo-800 hover:underline transition">
                    <i class="fas fa-arrow-left mr-1"></i> Retour à la connexion
                </a>
            </p>
        </div>
        
        <!-- Pied de page -->
        <div class="text-center mt-8">
            <p class="text-white/60 text-sm">
                <i class="far fa-copyright mr-1"></i> 2026 Platô.io - Tous droits réservés
            </p>
        </div>
    </div>

    <!-- JavaScript pour la force du mot de passe et la visibilité -->
    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength');
            const strengthText = document.getElementById('password-text');
            let strength = 0;
            let color = 'bg-gray-200';
            let text = 'Min. 8 caractères';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                    color = 'bg-red-500';
                    text = 'Faible';
                    break;
                case 2:
                    color = 'bg-yellow-500';
                    text = 'Moyen';
                    break;
                case 3:
                    color = 'bg-blue-500';
                    text = 'Fort';
                    break;
                case 4:
                    color = 'bg-green-500';
                    text = 'Très fort';
                    break;
            }
            
            if (password.length === 0) {
                color = 'bg-gray-200';
                text = 'Min. 8 caractères';
            }
            
            strengthBar.className = 'password-strength ' + color;
            strengthBar.style.width = (password.length / 32 * 100) + '%';
            strengthText.textContent = text;
            strengthText.className = 'text-xs mt-1 ' + 
                (strength === 0 ? 'text-gray-500' : 
                strength === 1 ? 'text-red-500' : 
                strength === 2 ? 'text-yellow-500' : 
                strength === 3 ? 'text-blue-500' : 'text-green-500');
        });
    </script>

</body>
</html>