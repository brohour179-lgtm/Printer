<main class="min-h-screen py-8">
    <div class="app-content max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                <i class="fas fa-user-circle mr-3 text-indigo-600"></i>Your Profile
            </h1>
            <p class="text-gray-600 text-lg">Manage and update your account information</p>
        </div>

        <!-- Profile Card -->
        <div class="bg-white/80 backdrop-blur-md rounded-3xl border border-gray-200/50 shadow-xl p-8">
            <!-- User Avatar Section -->
            <div class="text-center mb-10 pb-10 border-b border-gray-200">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-user text-white text-4xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900"><?php echo Security::escapeHTML($user['name']); ?></h2>
                <p class="text-gray-600 mt-1"><?php echo Security::escapeHTML($user['email']); ?></p>
                <p class="text-sm text-gray-500 mt-4">
                    <i class="fas fa-calendar mr-2"></i>Member since <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
                </p>
            </div>

            <!-- Edit Form -->
            <form method="POST" action="<?php echo APP_URL; ?>/profile/update" class="space-y-6" id="profileForm">
                <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo $csrf_token; ?>">

                <!-- Full Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-user mr-2 text-indigo-600"></i>Full Name
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="<?php echo Security::escapeHTML($user['name']); ?>" 
                        required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none font-medium text-gray-900"
                    >
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-envelope mr-2 text-indigo-600"></i>Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo Security::escapeHTML($user['email']); ?>" 
                        required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all outline-none font-medium text-gray-900"
                    >
                </div>

                <!-- Account Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mt-6">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-lock mr-2"></i>Your password is securely encrypted. To change your password, please use the security settings.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <button 
                        type="submit" 
                        class="flex-1 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold hover:shadow-lg hover:shadow-indigo-500/40 transition-all hover:scale-[1.02] active:scale-95"
                    >
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <a 
                        href="<?php echo APP_URL; ?>/dashboard" 
                        class="flex-1 py-3 rounded-xl bg-gray-200 text-gray-800 font-bold hover:bg-gray-300 transition-all text-center"
                    >
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                </div>
            </form>

            <!-- Additional Options -->
            <div class="mt-10 pt-10 border-t border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Account Settings</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-br from-red-50 to-pink-50 border border-red-200 rounded-xl p-4 hover:shadow-md transition-all">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-sign-out-alt text-red-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Sign Out</h4>
                                <p class="text-sm text-gray-600 mb-3">End your session</p>
                                <form method="POST" action="<?php echo APP_URL; ?>/logout">
                                    <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::escapeHTML($csrf_token); ?>">
                                    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700">Sign Out</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4 hover:shadow-md transition-all">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Security</h4>
                                <p class="text-sm text-gray-600 mb-3">Change your password</p>
                                <a href="javascript:void(0);" class="text-sm font-semibold text-green-600 hover:text-green-700">Coming Soon</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
