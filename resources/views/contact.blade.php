@extends('layouts.app')

@section('title', 'Contact Us - Grocly')

@section('content')
<div class="container" style="padding:60px 0;">
    <div style="max-width:720px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:48px;">
            <h1 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:clamp(24px,5vw,36px);margin-bottom:12px;">Contact Us</h1>
            <p style="color:var(--text-light);font-size:16px;">Have a question or feedback? We'd love to hear from you.</p>
        </div>

        <div class="responsive-stack" style="gap:40px;">
            <div>
                <form method="POST" action="{{ route('contact') }}" style="display:flex;flex-direction:column;gap:16px;">
                    @csrf
                    <div>
                        <label style="font-size:13px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:6px;">Your Name</label>
                        <input name="name" placeholder="John Doe" required style="width:100%;padding:12px 16px;border:1px solid var(--border);border-radius:10px;font-size:14px;outline:none;">
                    </div>
                    <div>
                        <label style="font-size:13px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:6px;">Email Address</label>
                        <input name="email" type="email" placeholder="john@example.com" required style="width:100%;padding:12px 16px;border:1px solid var(--border);border-radius:10px;font-size:14px;outline:none;">
                    </div>
                    <div>
                        <label style="font-size:13px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:6px;">Subject</label>
                        <input name="subject" placeholder="How can we help?" required style="width:100%;padding:12px 16px;border:1px solid var(--border);border-radius:10px;font-size:14px;outline:none;">
                    </div>
                    <div>
                        <label style="font-size:13px;font-weight:600;color:var(--text-dark);display:block;margin-bottom:6px;">Message</label>
                        <textarea name="message" placeholder="Tell us more about your inquiry..." required style="width:100%;padding:12px 16px;border:1px solid var(--border);border-radius:10px;font-size:14px;min-height:140px;outline:none;font-family:inherit;"></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="padding:14px;font-size:16px;">Send Message →</button>
                </form>
            </div>

            <div>
                <div style="background:#F8F9FA;border-radius:16px;padding:32px;">
                    <h3 style="font-family:'SF Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;font-size:20px;margin-bottom:24px;">Get in Touch</h3>
                    <div style="display:flex;flex-direction:column;gap:20px;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div>
                                <div style="font-weight:600;font-size:14px;">Email</div>
                                <div style="color:var(--text-light);font-size:13px;">support@grocly.com</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div>
                                <div style="font-weight:600;font-size:14px;">Phone</div>
                                <div style="color:var(--text-light);font-size:13px;">+1 (555) 123-4567</div>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div>
                                <div style="font-weight:600;font-size:14px;">Location</div>
                                <div style="color:var(--text-light);font-size:13px;">123 Market Street, London</div>
                            </div>
                        </div>
                    </div>
                    <hr style="border:0;border-top:1px solid var(--border);margin:24px 0;">
                    <p style="color:var(--text-light);font-size:13px;line-height:1.7;">We aim to respond to all inquiries within 24 hours during business days.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    input:focus, textarea:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px var(--primary-light) !important; }
</style>
@endsection
