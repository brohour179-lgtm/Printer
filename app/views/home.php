<main class="min-h-screen pt-20 pb-20">
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
        <div class="text-center mb-16">
            <h1 class="text-5xl sm:text-6xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-6 leading-tight">
                Secure PHP MVC Framework
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
                A modern, secure PHP MVC framework with built-in authentication, CSRF protection, and industry-leading security practices
            </p>
            
            <?php if (!$isLoggedIn): ?>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo APP_URL; ?>/register" class="px-8 py-3 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold hover:shadow-xl hover:shadow-indigo-500/40 transition-all hover:scale-105 transform">
                        <i class="fas fa-rocket mr-2"></i>Get Started
                    </a>
                    <a href="<?php echo APP_URL; ?>/login" class="px-8 py-3 rounded-full bg-white border-2 border-indigo-500 text-indigo-600 font-semibold hover:bg-indigo-50 transition-all">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                </div>
            <?php else: ?>
                <a href="<?php echo APP_URL; ?>/dashboard" class="inline-block px-8 py-3 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold hover:shadow-xl hover:shadow-indigo-500/40 transition-all hover:scale-105">
                    <i class="fas fa-th-large mr-2"></i>Go to Dashboard
                </a>
            <?php endif; ?>
        </div>

        <!-- Decorative elements -->
        <div class="relative mb-20">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-200 via-purple-200 to-pink-200 rounded-3xl blur-3xl opacity-20"></div>
            <div class="relative bg-white/80 backdrop-blur-md rounded-3xl border border-white/50 p-12 shadow-xl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-indigo-100">
                                <i class="fas fa-shield-alt text-indigo-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Enterprise Security</h3>
                            <p class="text-gray-600">CSRF protection, password hashing, XSS prevention, and SQL injection defense built-in</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-purple-100">
                                <i class="fas fa-cog text-purple-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Modern Architecture</h3>
                            <p class="text-gray-600">Clean MVC pattern with modular design, perfect for scalable applications</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-pink-100">
                                <i class="fas fa-bolt text-pink-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Lightning Fast</h3>
                            <p class="text-gray-600">Optimized with prepared statements, efficient routing, and caching support</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-xl bg-blue-100">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Authentication</h3>
                            <p class="text-gray-600">Complete user system with secure session management and password recovery</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
        <h2 class="text-4xl font-bold text-center mb-16 text-gray-900">Powerful Features</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Feature 1 -->
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/50 p-8 hover:shadow-xl hover:border-indigo-500/50 transition-all hover:-translate-y-2">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-lock text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Secure by Default</h3>
                <p class="text-gray-600 leading-relaxed">Password hashing with bcrypt, CSRF tokens, XSS prevention, and comprehensive input validation</p>
            </div>

            <!-- Feature 2 -->
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/50 p-8 hover:shadow-xl hover:border-purple-500/50 transition-all hover:-translate-y-2">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-database text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">PDO Database</h3>
                <p class="text-gray-600 leading-relaxed">Safe prepared statements, automatic parameterization, and efficient query execution</p>
            </div>

            <!-- Feature 3 -->
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/50 p-8 hover:shadow-xl hover:border-pink-500/50 transition-all hover:-translate-y-2">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-layers text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">MVC Pattern</h3>
                <p class="text-gray-600 leading-relaxed">Clean separation of concerns with controllers, models, and views for maintainability</p>
            </div>

            <!-- Feature 4 -->
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/50 p-8 hover:shadow-xl hover:border-blue-500/50 transition-all hover:-translate-y-2">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user-shield text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Authentication</h3>
                <p class="text-gray-600 leading-relaxed">User registration, login, session management, and profile management included</p>
            </div>

            <!-- Feature 5 -->
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/50 p-8 hover:shadow-xl hover:border-green-500/50 transition-all hover:-translate-y-2">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-rocket text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">High Performance</h3>
                <p class="text-gray-600 leading-relaxed">Optimized routing, caching support, and efficient resource management</p>
            </div>

            <!-- Feature 6 -->
            <div class="group bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/50 p-8 hover:shadow-xl hover:border-yellow-500/50 transition-all hover:-translate-y-2">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-yellow-500 to-yellow-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-code text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Developer Friendly</h3>
                <p class="text-gray-600 leading-relaxed">Clean API, excellent documentation, and easy to extend with custom features</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl blur-2xl opacity-30"></div>
            <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-12 sm:p-16 text-center">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Ready to build something amazing?</h2>
                <p class="text-indigo-100 text-lg mb-8">Start developing secure applications today</p>
                <?php if (!$isLoggedIn): ?>
                    <a href="<?php echo APP_URL; ?>/register" class="inline-block px-8 py-4 rounded-full bg-white text-indigo-600 font-bold hover:shadow-2xl transition-all hover:scale-105 text-lg">
                        <i class="fas fa-star mr-2"></i>Get Started Now
                    </a>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/dashboard" class="inline-block px-8 py-4 rounded-full bg-white text-indigo-600 font-bold hover:shadow-2xl transition-all hover:scale-105 text-lg">
                        <i class="fas fa-arrow-right mr-2"></i>Go to Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
