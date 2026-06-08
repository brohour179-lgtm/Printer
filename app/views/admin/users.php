<main class="min-h-screen py-8">
    <div class="app-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="page-kicker">Super Admin</div>
        <div class="page-heading">
            <div>
                <h1>User Management</h1>
                <p>Create users and manage app permissions.</p>
            </div>
            <div class="page-actions">
                <a href="<?php echo APP_URL; ?>/admin/logs" class="secondary-button">
                    <i class="fas fa-clock-rotate-left"></i>
                    <span>View Logs</span>
                </a>
            </div>
        </div>

        <div class="admin-grid">
            <div class="printer-panel">
                <div class="printer-panel-header">
                    <div class="panel-title">
                        <span class="panel-icon"><i class="fas fa-user-plus"></i></span>
                        <div>
                            <h2>Create User</h2>
                            <p>New users can be assigned a role immediately.</p>
                        </div>
                    </div>
                </div>
                <form method="POST" action="<?php echo APP_URL; ?>/admin/users" class="admin-form">
                    <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::escapeHTML($csrf_token); ?>">
                    <label>
                        <span>Full Name</span>
                        <input type="text" name="name" required>
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" name="email" required>
                    </label>
                    <label>
                        <span>Password</span>
                        <input type="password" name="password" required>
                    </label>
                    <label>
                        <span>Confirm Password</span>
                        <input type="password" name="password_confirm" required>
                    </label>
                    <label class="full-span">
                        <span>Role</span>
                        <select name="role" required>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?php echo Security::escapeHTML($role); ?>"><?php echo Security::escapeHTML($role); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <div class="form-actions">
                        <button type="submit" class="clean-button">
                            <i class="fas fa-save"></i>
                            <span>Create User</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="printer-panel">
                <div class="printer-panel-header">
                    <div class="panel-title">
                        <span class="panel-icon"><i class="fas fa-users-gear"></i></span>
                        <div>
                            <h2>Permissions</h2>
                            <p>Only Super Admin can change these roles.</p>
                        </div>
                    </div>
                </div>
                <div class="printer-table-wrap">
                    <table class="printer-table admin-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="printer-code"><?php echo Security::escapeHTML($user['name']); ?></td>
                                    <td><?php echo Security::escapeHTML($user['email']); ?></td>
                                    <td><span class="role-pill"><?php echo Security::escapeHTML($user['role'] ?? 'User'); ?></span></td>
                                    <td><?php echo Security::escapeHTML($user['created_at'] ?? ''); ?></td>
                                    <td>
                                        <form method="POST" action="<?php echo APP_URL; ?>/admin/users/<?php echo Security::routeToken((string) $user['id']); ?>/role" class="inline-role-form">
                                            <input type="hidden" name="<?php echo CSRF_TOKEN_NAME; ?>" value="<?php echo Security::escapeHTML($csrf_token); ?>">
                                            <select name="role" aria-label="Role for <?php echo Security::escapeHTML($user['name']); ?>">
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?php echo Security::escapeHTML($role); ?>" <?php echo ($user['role'] ?? 'User') === $role ? 'selected' : ''; ?>>
                                                        <?php echo Security::escapeHTML($role); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="secondary-button">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
