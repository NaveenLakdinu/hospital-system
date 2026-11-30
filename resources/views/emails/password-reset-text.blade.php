Hello {{ $userName ?? ($user->name ?? 'Patient') }},

You are receiving this email because we received a password reset request for your MediCare24 account at Family Care Medical Center & Pharmacy.

Reset your password using the link below:
{{ $url }}

This password reset link will expire in {{ $expireMinutes ?? 60 }} minutes.

If you did not request a password reset, no further action is required; your account and clinical credentials remain secure.

---
MediCare24 — Family Care Medical Center & Pharmacy
Kurunegala Road, Yapahuwa, Sri Lanka
