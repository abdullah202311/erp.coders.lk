<x-layouts.guest :title="'Login | Coders.lk Commercial ERP'">
    <div class="auth-showcase">
        <div class="auth-showcase-left">
            <div class="auth-left-inner">
                <div class="auth-product-lockup">
                    <img src="{{ asset('images/coderslk-logo-transparent.png') }}" alt="Coders.lk logo" class="auth-product-logo">
                    <div>
                        <div class="auth-product-name">Coders.lk</div>
                        <div class="auth-product-subtitle">Commercial ERP</div>
                    </div>
                </div>

                <div class="auth-hero-copy">
                    <h1>Manage Your Business Smarter <span>&amp; Better</span></h1>
                    <div class="auth-hero-rule"></div>
                    <p>A powerful ERP solution to manage operations, finance, projects, CRM and more in one place.</p>
                </div>

                <div class="auth-feature-list">
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Zm10 0a3 3 0 1 1 0-6 3 3 0 0 1 0 6ZM7 13c2.8 0 5 2.2 5 5v1H2v-1c0-2.8 2.2-5 5-5Zm10 0c2.8 0 5 2.2 5 5v1h-8v-1c0-1.9-.7-3.6-1.9-5H17Z" fill="currentColor"/></svg>
                        </div>
                        <div>
                            <strong>Role Based Access</strong>
                            <span>Secure and customizable role permissions</span>
                        </div>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm1 5v5.1l3.6 2.1-.9 1.5L11 13V7Z" fill="currentColor"/></svg>
                        </div>
                        <div>
                            <strong>Business Intelligence</strong>
                            <span>Real-time reports and analytics dashboard</span>
                        </div>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7V6a6 6 0 1 1 12 0v1h2a1 1 0 0 1 1 1v10a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V8a1 1 0 0 1 1-1Zm2 0h8V6a4 4 0 1 0-8 0v1Zm1 5h6v2H9v-2Z" fill="currentColor"/></svg>
                        </div>
                        <div>
                            <strong>Project Delivery</strong>
                            <span>Track projects, tasks and team performance</span>
                        </div>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 3 6 13h5l-1 8 7-10h-5l1-8Z" fill="currentColor"/></svg>
                        </div>
                        <div>
                            <strong>Finance Management</strong>
                            <span>Invoicing, payments, expenses and accounting</span>
                        </div>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 1 7 7c0 1.6-.5 3.1-1.5 4.3L21 17v2h-2v2h-3l-2.3-2.3A7 7 0 1 1 12 2Zm-3 8a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm6 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" fill="currentColor"/></svg>
                        </div>
                        <div>
                            <strong>Customer Relationship</strong>
                            <span>Manage leads, clients and communication</span>
                        </div>
                    </div>
                </div>

                <div class="auth-visual-stack">
                    <div class="auth-visual-chart"></div>
                    <div class="auth-visual-card">
                        <div class="auth-visual-label">Total Revenue</div>
                        <div class="auth-visual-value">Rs. 2,450,000</div>
                        <div class="auth-visual-note">+12.5% from last month</div>
                        <div class="auth-visual-bars">
                            <span></span><span></span><span></span><span></span>
                        </div>
                    </div>
                </div>

                <div class="auth-left-footer">
                    <div class="auth-left-footer-mark">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3Zm0 3.1 5 1.9v4c0 3.7-2.3 7.4-5 8.7-2.7-1.3-5-5-5-8.7V7l5-1.9Zm-1 9.4 4.2-4.2 1.4 1.4-5.6 5.6-3.2-3.2 1.4-1.4 1.8 1.8Z" fill="currentColor"/></svg>
                    </div>
                    <div>
                        <strong>Secure - Reliable - Scalable</strong>
                        <span>Your business, our technology.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-showcase-right">
            <div class="auth-panel">
                <div class="auth-panel-badge">
                    <img src="{{ asset('images/coderslk-logo-pdf.png') }}" alt="Coders.lk icon" class="auth-panel-logo">
                </div>
                <div class="auth-panel-kicker">Welcome Back</div>
                <h2>Sign in to Coders.lk</h2>
                <p>Access your ERP dashboard and manage your business efficiently.</p>

                <form method="POST" action="{{ route('login.store') }}" class="auth-form-grid" autocomplete="off">
                    @csrf
                    <div>
                        <label class="form-label auth-label">Email Address</label>
                        <div class="auth-input-wrap">
                            <span class="auth-input-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Zm0 2v.2L12 13l8-4.8V8H4Zm16 8V10.5l-7.5 4.5a1 1 0 0 1-1 0L4 10.5V16h16Z" fill="currentColor"/></svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control auth-input" autocomplete="off" spellcheck="false" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label auth-label">Password</label>
                        <div class="auth-input-wrap">
                            <span class="auth-input-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 9h-1V7a4 4 0 1 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm-7-2a2 2 0 1 1 4 0v2h-4V7Zm7 12H7v-8h10v8Z" fill="currentColor"/></svg>
                            </span>
                            <input type="password" name="password" id="password" class="form-control auth-input auth-input-password" autocomplete="off" required>
                            <button type="button" class="auth-password-toggle" id="password-toggle" aria-label="Show password">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5c5.6 0 10 5.7 10 7s-4.4 7-10 7S2 13.3 2 12s4.4-7 10-7Zm0 2c-3.8 0-7 3.5-7.8 5 .8 1.5 4 5 7.8 5s7-3.5 7.8-5C19 10.5 15.8 7 12 7Zm0 2.2A2.8 2.8 0 1 1 9.2 12 2.8 2.8 0 0 1 12 9.2Z" fill="currentColor"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="auth-form-meta">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" value="1" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Keep me signed in</label>
                        </div>
                        <span class="auth-form-help">Need reset access? Contact admin.</span>
                    </div>

                    <button type="submit" class="btn auth-submit-btn">Sign In</button>
                </form>

                <div class="auth-copyright">
                    &copy; {{ now()->year }} Coders.lk. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (() => {
                const toggle = document.getElementById('password-toggle');
                const password = document.getElementById('password');

                toggle?.addEventListener('click', () => {
                    const showing = password.type === 'text';
                    password.type = showing ? 'password' : 'text';
                    toggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
                });
            })();
        </script>
    @endpush
</x-layouts.guest>
