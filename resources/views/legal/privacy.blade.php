@extends('layouts.app')

@section('title', 'Privacy Policy - Spin and Win')
@section('description', 'Learn how we protect your personal information and maintain your privacy on our gaming platform.')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-5 fw-bold mb-3">🔒 Privacy Policy</h1>
                <p class="lead text-muted">Your privacy is important to us. Learn how we protect your information.</p>
                <small class="text-muted">Last updated: {{ now()->format('F j, Y') }}</small>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    
                    <!-- Introduction -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">1. Introduction</h3>
                        <p>At Spin and Win ("we," "our," or "us"), we are committed to protecting your privacy and personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our gaming platform and services.</p>
                        <p>By using our services, you consent to the data practices described in this policy. If you do not agree with our practices, please do not use our services.</p>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Our Commitment:</strong> We never sell your personal information to third parties and use industry-standard security measures to protect your data.
                        </div>
                    </section>

                    <!-- Information We Collect -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">2. Information We Collect</h3>
                        
                        <h5 class="fw-bold mb-3">2.1 Personal Information</h5>
                        <p>When you register and use our services, we collect:</p>
                        <ul>
                            <li><strong>Identity Information:</strong> Full name, date of birth, government-issued ID</li>
                            <li><strong>Contact Information:</strong> Email address, phone number, postal address</li>
                            <li><strong>Location Information:</strong> City, state, country of residence</li>
                            <li><strong>Financial Information:</strong> Bank account details, transaction history</li>
                            <li><strong>Verification Documents:</strong> ID cards, utility bills, bank statements</li>
                        </ul>

                        <h5 class="fw-bold mb-3">2.2 Gaming Information</h5>
                        <ul>
                            <li>Game participation history</li>
                            <li>Stakes placed and winnings received</li>
                            <li>Account balance and transaction records</li>
                            <li>Gaming preferences and patterns</li>
                        </ul>

                        <h5 class="fw-bold mb-3">2.3 Technical Information</h5>
                        <ul>
                            <li>IP address and device information</li>
                            <li>Browser type and version</li>
                            <li>Operating system and device specifications</li>
                            <li>Login times and session duration</li>
                            <li>Cookies and similar tracking technologies</li>
                        </ul>

                        <h5 class="fw-bold mb-3">2.4 Communication Records</h5>
                        <ul>
                            <li>Customer support conversations</li>
                            <li>Email communications</li>
                            <li>Chat logs and support tickets</li>
                            <li>Feedback and survey responses</li>
                        </ul>
                    </section>

                    <!-- How We Use Your Information -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">3. How We Use Your Information</h3>
                        
                        <h5 class="fw-bold mb-3">3.1 Service Provision</h5>
                        <ul>
                            <li>Create and manage your account</li>
                            <li>Process game participation and transactions</li>
                            <li>Calculate and distribute winnings</li>
                            <li>Provide customer support</li>
                            <li>Send important service notifications</li>
                        </ul>

                        <h5 class="fw-bold mb-3">3.2 Security and Compliance</h5>
                        <ul>
                            <li>Verify your identity and age</li>
                            <li>Prevent fraud and money laundering</li>
                            <li>Comply with legal and regulatory requirements</li>
                            <li>Monitor for suspicious activities</li>
                            <li>Maintain platform security</li>
                        </ul>

                        <h5 class="fw-bold mb-3">3.3 Service Improvement</h5>
                        <ul>
                            <li>Analyze usage patterns and preferences</li>
                            <li>Improve our games and features</li>
                            <li>Develop new services and offerings</li>
                            <li>Conduct research and analytics</li>
                        </ul>

                        <h5 class="fw-bold mb-3">3.4 Marketing and Communication</h5>
                        <ul>
                            <li>Send promotional offers and updates (with consent)</li>
                            <li>Personalize your gaming experience</li>
                            <li>Conduct surveys and gather feedback</li>
                            <li>Share winner announcements (with consent)</li>
                        </ul>
                    </section>

                    <!-- Information Sharing -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">4. Information Sharing and Disclosure</h3>
                        
                        <div class="alert alert-success">
                            <i class="fas fa-lock me-2"></i>
                            <strong>We Never Sell Your Data:</strong> We do not sell, rent, or trade your personal information to third parties for marketing purposes.
                        </div>

                        <h5 class="fw-bold mb-3">4.1 When We Share Information</h5>
                        <p>We may share your information only in the following circumstances:</p>
                        
                        <h6 class="fw-bold">Service Providers</h6>
                        <ul>
                            <li>Payment processors for deposits and withdrawals</li>
                            <li>Identity verification services</li>
                            <li>Cloud hosting and data storage providers</li>
                            <li>Customer support platforms</li>
                            <li>Email and SMS service providers</li>
                        </ul>

                        <h6 class="fw-bold">Legal Requirements</h6>
                        <ul>
                            <li>Compliance with court orders or legal processes</li>
                            <li>Cooperation with law enforcement investigations</li>
                            <li>Regulatory reporting requirements</li>
                            <li>Protection of our legal rights and interests</li>
                        </ul>

                        <h6 class="fw-bold">Business Transfers</h6>
                        <ul>
                            <li>In case of merger, acquisition, or sale of assets</li>
                            <li>During business restructuring or reorganization</li>
                        </ul>

                        <h6 class="fw-bold">Public Information</h6>
                        <ul>
                            <li>Winner announcements (username and location only, with consent)</li>
                            <li>Leaderboards and public statistics (anonymized)</li>
                        </ul>
                    </section>

                    <!-- Data Security -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">5. Data Security</h3>
                        
                        <h5 class="fw-bold mb-3">5.1 Security Measures</h5>
                        <p>We implement comprehensive security measures to protect your information:</p>
                        <ul>
                            <li><strong>Encryption:</strong> 256-bit SSL encryption for all data transmission</li>
                            <li><strong>Secure Storage:</strong> Encrypted databases with restricted access</li>
                            <li><strong>Access Controls:</strong> Multi-factor authentication for staff access</li>
                            <li><strong>Regular Audits:</strong> Security assessments and penetration testing</li>
                            <li><strong>Monitoring:</strong> 24/7 security monitoring and threat detection</li>
                            <li><strong>Backup Systems:</strong> Regular data backups and disaster recovery plans</li>
                        </ul>

                        <h5 class="fw-bold mb-3">5.2 Payment Security</h5>
                        <ul>
                            <li>PCI DSS compliant payment processing</li>
                            <li>Tokenization of sensitive payment data</li>
                            <li>Secure payment gateways (Paystack, Flutterwave)</li>
                            <li>Fraud detection and prevention systems</li>
                        </ul>

                        <h5 class="fw-bold mb-3">5.3 Your Security Responsibilities</h5>
                        <ul>
                            <li>Keep your login credentials secure</li>
                            <li>Use strong, unique passwords</li>
                            <li>Enable two-factor authentication</li>
                            <li>Log out after each session</li>
                            <li>Report suspicious activities immediately</li>
                        </ul>
                    </section>

                    <!-- Your Rights -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">6. Your Privacy Rights</h3>
                        
                        <p>You have the following rights regarding your personal information:</p>
                        
                        <h5 class="fw-bold mb-3">6.1 Access and Portability</h5>
                        <ul>
                            <li>Request a copy of your personal data</li>
                            <li>Download your account information</li>
                            <li>Receive data in a portable format</li>
                        </ul>

                        <h5 class="fw-bold mb-3">6.2 Correction and Updates</h5>
                        <ul>
                            <li>Update your profile information</li>
                            <li>Correct inaccurate data</li>
                            <li>Complete incomplete information</li>
                        </ul>

                        <h5 class="fw-bold mb-3">6.3 Deletion and Restriction</h5>
                        <ul>
                            <li>Request deletion of your account and data</li>
                            <li>Restrict processing of your information</li>
                            <li>Object to certain data processing activities</li>
                        </ul>

                        <h5 class="fw-bold mb-3">6.4 Marketing Preferences</h5>
                        <ul>
                            <li>Opt-out of marketing communications</li>
                            <li>Manage email and SMS preferences</li>
                            <li>Control personalized advertising</li>
                        </ul>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>How to Exercise Your Rights:</strong> Contact our privacy team at privacy@spinandwin.ng or use the privacy controls in your account settings.
                        </div>
                    </section>

                    <!-- Data Retention -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">7. Data Retention</h3>
                        
                        <h5 class="fw-bold mb-3">7.1 Retention Periods</h5>
                        <ul>
                            <li><strong>Account Information:</strong> Retained while your account is active</li>
                            <li><strong>Transaction Records:</strong> 7 years for financial compliance</li>
                            <li><strong>Gaming History:</strong> 5 years for audit and dispute resolution</li>
                            <li><strong>Communication Records:</strong> 3 years for customer service</li>
                            <li><strong>Technical Logs:</strong> 1 year for security and troubleshooting</li>
                        </ul>

                        <h5 class="fw-bold mb-3">7.2 Account Closure</h5>
                        <p>When you close your account:</p>
                        <ul>
                            <li>Personal information is deleted within 30 days</li>
                            <li>Financial records are retained for legal compliance</li>
                            <li>Anonymized data may be retained for analytics</li>
                            <li>You can request complete deletion (subject to legal requirements)</li>
                        </ul>
                    </section>

                    <!-- Cookies and Tracking -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">8. Cookies and Tracking Technologies</h3>
                        
                        <h5 class="fw-bold mb-3">8.1 Types of Cookies We Use</h5>
                        <ul>
                            <li><strong>Essential Cookies:</strong> Required for basic site functionality</li>
                            <li><strong>Performance Cookies:</strong> Help us improve site performance</li>
                            <li><strong>Functional Cookies:</strong> Remember your preferences and settings</li>
                            <li><strong>Analytics Cookies:</strong> Understand how you use our site</li>
                        </ul>

                        <h5 class="fw-bold mb-3">8.2 Managing Cookies</h5>
                        <p>You can control cookies through:</p>
                        <ul>
                            <li>Browser settings and preferences</li>
                            <li>Our cookie consent banner</li>
                            <li>Privacy settings in your account</li>
                            <li>Third-party opt-out tools</li>
                        </ul>
                    </section>

                    <!-- International Transfers -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">9. International Data Transfers</h3>
                        
                        <p>Your information may be transferred to and processed in countries other than Nigeria for:</p>
                        <ul>
                            <li>Cloud storage and hosting services</li>
                            <li>Payment processing</li>
                            <li>Customer support services</li>
                            <li>Technical maintenance and updates</li>
                        </ul>

                        <p>We ensure adequate protection through:</p>
                        <ul>
                            <li>Contractual safeguards with service providers</li>
                            <li>Compliance with international privacy standards</li>
                            <li>Regular security assessments</li>
                        </ul>
                    </section>

                    <!-- Children's Privacy -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">10. Children's Privacy</h3>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-child me-2"></i>
                            <strong>Age Restriction:</strong> Our services are not intended for individuals under 18 years of age.
                        </div>

                        <p>We do not knowingly collect personal information from children under 18. If we discover that we have collected information from a minor:</p>
                        <ul>
                            <li>We will delete the information immediately</li>
                            <li>The account will be suspended</li>
                            <li>Parents/guardians will be notified</li>
                            <li>Any funds will be returned</li>
                        </ul>
                    </section>

                    <!-- Changes to Privacy Policy -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">11. Changes to This Privacy Policy</h3>
                        
                        <p>We may update this Privacy Policy from time to time. When we make changes:</p>
                        <ul>
                            <li>We will post the updated policy on our website</li>
                            <li>We will notify you via email for significant changes</li>
                            <li>The "Last Updated" date will be revised</li>
                            <li>Changes become effective 30 days after notification</li>
                        </ul>

                        <p>We encourage you to review this policy periodically to stay informed about how we protect your information.</p>
                    </section>

                    <!-- Contact Information -->
                    <section class="mb-5">
                        <h3 class="fw-bold text-primary mb-3">12. Contact Us</h3>
                        
                        <p>If you have questions about this Privacy Policy or our data practices, please contact us:</p>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold">Privacy Officer</h6>
                                <p>
                                    <strong>Email:</strong> privacy@spinandwin.ng<br>
                                    <strong>Phone:</strong> +234 (0) 800 PRIVACY<br>
                                    <strong>Response Time:</strong> 48 hours
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold">General Contact</h6>
                                <p>
                                    <strong>Support:</strong> support@spinandwin.ng<br>
                                    <strong>Address:</strong> Lagos, Nigeria<br>
                                    <strong>Business Hours:</strong> 9 AM - 6 PM WAT
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Consent -->
                    <div class="alert alert-primary">
                        <h5 class="fw-bold mb-2">
                            <i class="fas fa-check-circle me-2"></i>
                            Your Consent
                        </h5>
                        <p class="mb-0">By using our services, you acknowledge that you have read and understood this Privacy Policy and consent to the collection, use, and disclosure of your information as described herein.</p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px;">
                <!-- Quick Navigation -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>
                            Quick Navigation
                        </h5>
                    </div>
                    <div class="card-body">
                        <nav class="nav flex-column">
                            <a class="nav-link" href="#introduction">1. Introduction</a>
                            <a class="nav-link" href="#information-collect">2. Information We Collect</a>
                            <a class="nav-link" href="#how-we-use">3. How We Use Information</a>
                            <a class="nav-link" href="#information-sharing">4. Information Sharing</a>
                            <a class="nav-link" href="#data-security">5. Data Security</a>
                            <a class="nav-link" href="#your-rights">6. Your Rights</a>
                            <a class="nav-link" href="#data-retention">7. Data Retention</a>
                            <a class="nav-link" href="#cookies">8. Cookies & Tracking</a>
                            <a class="nav-link" href="#international">9. International Transfers</a>
                            <a class="nav-link" href="#children">10. Children's Privacy</a>
                            <a class="nav-link" href="#changes">11. Policy Changes</a>
                            <a class="nav-link" href="#contact">12. Contact Us</a>
                        </nav>
                    </div>
                </div>

                <!-- Privacy Tools -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-tools me-2"></i>
                            Privacy Tools
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="mailto:privacy@spinandwin.ng" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-envelope me-2"></i>
                                Contact Privacy Team
                            </a>
                            @auth
                                <a href="{{ route('account.privacy') }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-cog me-2"></i>
                                    Privacy Settings
                                </a>
                                <a href="{{ route('account.download-data') }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-download me-2"></i>
                                    Download My Data
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .nav-link {
        color: #6c757d;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        color: #28a745;
        padding-left: 10px;
    }
    
    section {
        scroll-margin-top: 100px;
    }
    
    h6.fw-bold {
        color: #495057;
        margin-top: 1rem;
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endpush
@endsection