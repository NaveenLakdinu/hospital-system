<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nurse Profile</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        * { box-sizing: border-box; }

        :root {
            --primary: #0a9368;
            --primary-dark: #087553;
            --primary-soft: #e9f8f3;
            --text: #182236;
            --muted: #758197;
            --border: #e6edf1;
            --bg: #f5f7fa;
            --surface: #ffffff;
            --blue-soft: #edf6ff;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, #dcfaf0 0%, transparent 26%),
                radial-gradient(circle at top right, #edf4ff 0%, transparent 28%),
                var(--bg);
        }

        .page {
            max-width: 1350px;
            margin: 0 auto;
            padding: 28px;
        }
/* =========================
   NURSE PROFILE NAVBAR
========================= */

.profile-topbar {
    width: 100%;

    background: rgba(255, 255, 255, 0.97);

    border: 1px solid #e7edf1;
    border-radius: 20px;

    padding: 16px 22px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 24px;

    margin-bottom: 24px;

    box-shadow:
        0 8px 28px rgba(31, 41, 55, 0.04);
}


/* LEFT SIDE */

.brand-area {
    display: flex;
    align-items: center;
    gap: 20px;
}

.brand-logo {
    width: 165px;
    height: 62px;

    object-fit: contain;
    object-position: left center;

    display: block;
}

.navbar-divider {
    width: 1px;
    height: 58px;

    background: #e4e9ed;
}

.portal-info {
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.topbar-title {
    font-size: 20px;
    font-weight: 800;

    color: #182236;
}

.topbar-subtitle {
    margin-top: 5px;

    color: #8a95a6;

    font-size: 13px;
}


/* RIGHT SIDE */

.topbar-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;

    gap: 10px;

    margin-left: auto;
}

.logout-form {
    margin: 0;
}


/* NURSE WORKSPACE BUTTON */

.workspace-btn {
    height: 48px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 9px;

    padding: 0 19px;

    background: #08a67a;
    color: white;

    border-radius: 12px;

    text-decoration: none;

    font-size: 14px;
    font-weight: 700;

    transition: 0.2s ease;

    box-shadow:
        0 6px 16px rgba(8, 166, 122, 0.14);
}

.workspace-btn:hover {
    background: #078b67;

    transform: translateY(-1px);

    box-shadow:
        0 8px 20px rgba(8, 166, 122, 0.20);
}


/* LOGOUT */

.logout-btn {
    height: 48px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    padding: 0 18px;

    background: #fff5f5;
    color: #dc3545;

    border: 1px solid #f0b8bd;
    border-radius: 12px;

    font-family: Arial, sans-serif;
    font-size: 14px;
    font-weight: 700;

    cursor: pointer;

    transition: 0.2s ease;
}

.logout-btn:hover {
    background: #dc3545;
    color: white;

    border-color: #dc3545;

    transform: translateY(-1px);
}


/* MOBILE */

@container staff-dashboard (max-width: 850px) {

    .profile-topbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .topbar-actions {
        margin-left: 0;
        width: 100%;
    }
}

@container staff-dashboard (max-width: 600px) {

    .brand-area {
        width: 100%;
    }

    .brand-logo {
        width: 140px;
        height: auto;
    }

    .navbar-divider {
        display: none;
    }

    .portal-info {
        display: none;
    }

    .topbar-actions {
        width: 100%;
    }

    .workspace-btn,
    .logout-form {
        flex: 1;
    }

    .logout-btn {
        width: 100%;
    }
}

        .back-btn:hover {
            background: var(--primary);
            color: white;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        .card {
            background: rgba(255,255,255,.98);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 10px 35px rgba(31,41,55,.04);
        }

        .hero-card {
            background: linear-gradient(120deg, rgba(223,250,242,.98), rgba(236,246,255,.98));
            border: 1px solid #dcefe8;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #daf8eb;
            color: #087d5a;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0fb179;
        }

        .name {
            margin: 0;
            font-size: 34px;
            letter-spacing: -.5px;
        }

        .role {
            margin-top: 8px;
            color: #5d6d82;
            font-size: 15px;
            font-weight: 600;
        }

        .intro {
            margin-top: 15px;
            color: #657387;
            font-size: 14px;
            line-height: 1.7;
            max-width: 750px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .section-mark {
            width: 5px;
            height: 28px;
            border-radius: 20px;
            background: linear-gradient(to bottom, #16c991, #26a4dc);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-box {
            background: #fbfcfd;
            border: 1px solid #e9eef2;
            border-radius: 18px;
            padding: 20px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
        }

        .info-icon {
            min-width: 54px;
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: #e9f8f3;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .label {
            color: #8a96a8;
            font-size: 13px;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .value {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.5;
        }

        .bio-box {
            background: linear-gradient(120deg, #eefaf5, #f3f8ff);
            border-radius: 18px;
            padding: 22px;
            color: #5b6a80;
            line-height: 1.8;
            font-size: 15px;
        }

        .status-card {
            text-align: center;
        }

        .verified-icon {
            width: 110px;
            height: 110px;
            margin: 0 auto 18px;
            border-radius: 30px;
            background: linear-gradient(135deg, #dff8ef, #edf5ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }

        .status-card h3 {
            margin: 0 0 12px;
            font-size: 22px;
        }

        .status-card p {
            color: #7b8798;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .detail-list {
            margin-top: 22px;
            border-top: 1px solid #edf1f3;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid #edf1f3;
        }

        .detail-name {
            color: #7b8798;
            font-size: 14px;
        }

        .detail-value {
            font-weight: 800;
            font-size: 16px;
        }

        .active {
            color: var(--primary);
        }

        @container staff-dashboard (max-width: 950px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        @container staff-dashboard (max-width: 700px) {
            .page { padding: 14px; }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .name {
                font-size: 28px;
            }
            .back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 10px 15px;

    background: #f3faf7;
    color: #0a9368;

    border: 1px solid #cae9dc;
    border-radius: 10px;

    text-decoration: none;

    font-size: 13px;
    font-weight: 700;

    transition: 0.2s ease;
}

.back-btn:hover {
    background: #0a9368;
    color: white;
    border-color: #0a9368;
}

.back-btn svg {
    flex-shrink: 0;
}
        }

        /* Queue & Summary stats */
        .queue-section {
            margin-top: 28px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 14px rgba(31, 41, 55, 0.03);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .stat-val {
            font-size: 24px;
            font-weight: 800;
            color: #182236;
        }
        .stat-lbl {
            font-size: 13px;
            color: #7b8798;
            margin-top: 3px;
            font-weight: 600;
        }
        .queue-table-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(31, 41, 55, 0.04);
        }
        .queue-table-header {
            padding: 22px 28px;
            border-bottom: 1px solid #edf1f3;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .queue-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .queue-table th {
            background: #f8fafc;
            padding: 14px 22px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #edf1f3;
        }
        .queue-table td {
            padding: 16px 22px;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .action-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            background: #e9f8f3;
            color: #087d5a;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: 0.15s ease;
        }
        .action-link:hover {
            background: #0a9368;
            color: white;
        }

        @container staff-dashboard (max-width: 850px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        .profile-edit { margin-top: 16px; }
        .profile-edit-trigger {
            display: inline-block; padding: 9px 14px; border: 0; border-radius: 9px;
            background: #047857; color: #fff; font: inherit; font-weight: 600; cursor: pointer;
        }
        .profile-edit form { display: grid; gap: 8px; margin-top: 12px; }
        .profile-edit input, .profile-edit textarea {
            box-sizing: border-box; width: 100%; min-width: 0; padding: 8px;
            border: 1px solid #cbd5e1; border-radius: 8px; font: inherit;
        }
        .profile-edit button { justify-self: start; margin-top: 6px; }
    </style>
    <link rel="stylesheet" href="{{ asset('css/staff-portal.css') }}">
</head>
<body>
<x-staff-portal portal="nurse">

@php
    $nurse = $nurse ?? Auth::user();
    $user = $nurse;
@endphp

<div class="page" x-data="triageModal()">

   <div class="profile-topbar">

    <!-- LEFT SIDE -->
    <div class="brand-area">

        <img
            src="{{ asset('images/medicare24-logo.png') }}"
            alt="MediCare24"
            class="brand-logo"
        >

        <div class="navbar-divider"></div>

        <div class="portal-info">

            <div class="topbar-title">
                Nurse Portal
            </div>

            <div class="topbar-subtitle">
                Patient Preparation & Clinical Support
            </div>

        </div>

    </div>


    <!-- RIGHT SIDE -->
    <div class="topbar-actions">

        <a
            href="{{ route('nurse.dashboard') }}"
            class="workspace-btn"
        >
            <svg
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
            >
                <rect x="3" y="3" width="7" height="7"></rect>
                <rect x="14" y="3" width="7" height="7"></rect>
                <rect x="3" y="14" width="7" height="7"></rect>
                <rect x="14" y="14" width="7" height="7"></rect>
            </svg>

            Nurse Workspace
        </a>


        <form
            method="POST"
            action="{{ route('logout') }}"
            class="logout-form"
        >
            @csrf

            <button
                type="submit"
                class="logout-btn"
            >
                <svg
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>

                Logout
            </button>

        </form>

    </div>

</div>

    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 14px; margin-bottom: 22px; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: 14px; box-shadow: 0 4px 12px rgba(10, 147, 104, 0.08);">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 14px; margin-bottom: 22px; font-size: 14px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.06);">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 700; margin-bottom: 6px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                Please correct the errors below:
            </div>
            <ul style="margin: 0; padding-left: 28px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-grid">

        <div>
            <div class="card hero-card">
                <div class="badge">
                    <span class="badge-dot"></span>
                    Active Nurse Officer
                </div>

                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" x-on:error="$el.hidden = true" alt="Profile photo" width="72" height="72"
                         style="border-radius: 50%; object-fit: cover;">
                @endif
                <h1 class="name">{{ $nurse->name }}</h1>
                <div class="role">Staff Nurse • Patient Preparation &amp; Clinical Support</div>

                <div class="intro">
                    Authorized clinical healthcare provider responsible for vital sign assessments, patient triage, pre-consultation documentation, and smooth clinic care workflows.
                </div>

                <details class="profile-edit" @if ($errors->hasAny(['name', 'email', 'phone', 'bio', 'avatar'])) open @endif>
                    <summary class="profile-edit-trigger">Edit Profile</summary>
                    <form method="POST" action="{{ route('nurse.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        @foreach (['name' => 'Name', 'email' => 'Email address', 'phone' => 'Phone', 'bio' => 'Professional bio'] as $field => $label)
                            <label for="nurse-profile-{{ $field }}">{{ $label }}</label>
                            @if ($field === 'bio')
                                <textarea id="nurse-profile-bio" name="bio" maxlength="1000" rows="3">{{ is_string(old('bio', $nurse->bio)) ? old('bio', $nurse->bio) : '' }}</textarea>
                            @else
                                <input id="nurse-profile-{{ $field }}" name="{{ $field }}"
                                       type="{{ ['email' => 'email', 'phone' => 'tel'][$field] ?? 'text' }}"
                                       maxlength="{{ $field === 'phone' ? 30 : 255 }}"
                                       value="{{ is_string(old($field, $nurse->{$field})) ? old($field, $nurse->{$field}) : '' }}"
                                       @required($field !== 'phone')>
                            @endif
                        @endforeach

                        <label for="nurse-profile-avatar">Profile photo</label>
                        <input id="nurse-profile-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp">
                        <button type="submit" class="profile-edit-trigger">Save Profile</button>
                    </form>
                </details>
            </div>

            <div class="card" style="margin-top: 22px;">
                <div class="section-title">
                    <span class="section-mark"></span>
                    <span>Professional Information</span>
                </div>

                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16v16H4z"></path>
                                <path d="M4 8h16"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="label">Email Address</div>
                            <div class="value">{{ $user->email }}</div>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20"></path>
                                <path d="M5 9h14"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="label">Department</div>
                            <div class="value">Patient Preparation Unit</div>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 7v5l3 2"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="label">Primary Responsibility</div>
                            <div class="value">Vitals & Pre-Consultation Checks</div>
                        </div>
                    </div>

                    <div class="info-box">
                        <div class="info-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 3h12v18H6z"></path>
                                <path d="M9 7h6"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="label">Staff ID</div>
                            <div class="value">{{ 'NUR-' . str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top: 22px;">
                <div class="section-title">
                    <span class="section-mark"></span>
                    <span>About Nurse</span>
                </div>

                <div class="bio-box">
                    {{ $nurse->bio ?? 'Dedicated nursing staff member supporting smooth clinic operations through accurate vital sign documentation, patient handling, and efficient coordination before doctor consultations.' }}
                </div>
            </div>
        </div>

        <div>
            <div class="card status-card">
                <div class="verified-icon">
                    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3l2.6 2.2 3.4.4 1.3 3.2 2.4 2.3-1.1 3.3.4 3.4-3.2 1.3-2.3 2.4-3.3-1.1-3.4.4-1.3-3.2-2.4-2.3 1.1-3.3-.4-3.4 3.2-1.3L12 3z"></path>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>
                </div>

                <h3>Verified Nurse</h3>

                <p>
                    This nursing account is active in the clinic portal and can manage
                    patient preparation and vital sign records.
                </p>

                <div class="detail-list">
                    <div class="detail-row">
                        <span class="detail-name">Account</span>
                        <span class="detail-value active">Active</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-name">Role</span>
                        <span class="detail-value">{{ ucfirst($user->role) }}</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-name">Workspace</span>
                        <span class="detail-value">Nurse Portal</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-name">Access Level</span>
                        <span class="detail-value">Clinical Support</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Triage KPI Summary Cards & Search --}}
    <div class="queue-section">
        {{-- Patient & Token Search Bar --}}
        <div style="background: #ffffff; border: 1px solid var(--border); border-radius: 18px; padding: 16px 20px; margin-bottom: 20px; box-shadow: 0 4px 14px rgba(31, 41, 55, 0.03);">
            <form method="GET" action="{{ route('nurse.profile') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 260px; position: relative;">
                    <svg style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8;" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search patient queue by name, token number, or appointment ref..."
                        style="width: 100%; padding: 11px 16px 11px 42px; border: 1px solid #cbd5e1; border-radius: 12px; font-size: 14px; outline: none; box-sizing: border-box;"
                    >
                </div>
                <button
                    type="submit"
                    style="padding: 11px 20px; background: #0a9368; color: #ffffff; border: none; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(10, 147, 104, 0.2);"
                >
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    Search Queue
                </button>
                @if(!empty($search))
                    <a
                        href="{{ route('nurse.profile') }}"
                        style="padding: 11px 16px; background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; border-radius: 12px; font-size: 14px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;"
                    >
                        ✕ Clear Filter
                    </a>
                @endif
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fef3c7; color:#d97706;">
                    ⏳
                </div>
                <div>
                    <div class="stat-val">{{ $pendingCount ?? 0 }}</div>
                    <div class="stat-lbl">Awaiting Check-in</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background:#e0f2fe; color:#0284c7;">
                    🩺
                </div>
                <div>
                    <div class="stat-val">{{ $approvedCount ?? 0 }}</div>
                    <div class="stat-lbl">Forwarded to Doctor</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background:#e8faf4; color:#0a9368;">
                    📋
                </div>
                <div>
                    <div class="stat-val">{{ $totalToday ?? 0 }}</div>
                    <div class="stat-lbl">Total Today</div>
                </div>
            </div>
        </div>

        <div class="queue-table-card">
            <div class="queue-table-header">
                <div>
                    <h2 style="margin:0; font-size:18px; font-weight:800; color:#182236; display: flex; align-items: center; gap: 8px;">
                        <span>Awaiting Nurse Check-in</span>
                        <span style="background: #fef3c7; color: #d97706; font-size: 12px; padding: 3px 9px; border-radius: 999px; font-weight: 700;">{{ $pendingCount ?? $pendingAppointments->count() }} Waiting</span>
                    </h2>
                    <p style="margin:4px 0 0; font-size:12px; color:#7b8798;">Review arriving patients, measure clinical vitals, and forward approved patients to the doctor.</p>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="queue-table">
                    <thead>
                        <tr>
                            <th>Token / Time</th>
                            <th>Patient Name</th>
                            <th>Assigned Doctor</th>
                            <th>Reason for Visit</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendingAppointments as $appointment)
                            <tr>
                                <td>
                                    <span style="font-weight: 800; color: #0a9368; font-size: 15px;">#{{ $appointment->token_number ?? '—' }}</span>
                                    <div style="font-size: 11px; color: #7b8798;">
                                        {{ $appointment->appointment_time ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') : 'Scheduled' }}
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: #182236; font-size: 14px;">{{ $appointment->patient->name ?? 'Walk-in Patient' }}</span>
                                    <div style="font-size: 11px; color: #7b8798;">Ref: {{ $appointment->appointment_number }}</div>
                                </td>
                                <td>
                                    <span style="font-weight: 600; color: #334155;">{{ $appointment->doctor->user->name ?? 'Doctor On Duty' }}</span>
                                    <div style="font-size: 11px; color: #7b8798;">{{ $appointment->doctor->specialization ?? 'General Care' }}</div>
                                </td>
                                <td>
                                    <span style="color: #475569; font-size: 13px;">{{ $appointment->reason_for_visit ?: 'General Consultation' }}</span>
                                </td>
                                <td>
                                    <span class="status-badge" style="background:#fef3c7; color:#b45309; border: 1px solid #fde68a;">
                                        ● Awaiting Nurse Check-in
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <button
                                        type="button"
                                        class="action-link"
                                        style="border: none; cursor: pointer; background: #0a9368; color: #ffffff;"
                                        @click="openModal({
                                            id: {{ $appointment->id }},
                                            token: '{{ $appointment->token_number ?? '' }}',
                                            patient: '{{ addslashes($appointment->patient->name ?? 'Walk-in Patient') }}',
                                            doctor: '{{ addslashes($appointment->doctor->user->name ?? 'Doctor') }}',
                                            bp: '{{ addslashes($appointment->blood_pressure ?? '') }}',
                                            temp: '{{ addslashes($appointment->temperature ?? '') }}',
                                            weight: '{{ addslashes($appointment->weight ?? '') }}',
                                            pulse: '{{ addslashes($appointment->pulse_rate ?? '') }}',
                                            notes: '{{ addslashes(preg_replace('/\s+/', ' ', $appointment->nurse_notes ?? '')) }}'
                                        })"
                                    >
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
                                        Enter Vitals &amp; Accept
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px 20px; color: #94a3b8; font-size: 13px;">
                                    No pending appointments awaiting nurse check-in at this time.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Forwarded to Doctor Queue --}}
        <div class="queue-table-card" style="margin-top: 24px;">
            <div class="queue-table-header">
                <div>
                    <h2 style="margin:0; font-size:18px; font-weight:800; color:#182236; display: flex; align-items: center; gap: 8px;">
                        <span>Checked-in &amp; Forwarded to Doctor</span>
                        <span style="background: #e0f2fe; color: #0284c7; font-size: 12px; padding: 3px 9px; border-radius: 999px; font-weight: 700;">{{ $approvedCount ?? $approvedAppointments->count() }} Processed</span>
                    </h2>
                    <p style="margin:4px 0 0; font-size:12px; color:#7b8798;">Patients with documented vitals active and ready for clinical consultation with the physician.</p>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="queue-table">
                    <thead>
                        <tr>
                            <th>Token / Doctor</th>
                            <th>Patient Info</th>
                            <th>Recorded Vitals</th>
                            <th>Clinical Notes</th>
                            <th>Triage Approval</th>
                            <th style="text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($approvedAppointments as $appointment)
                            <tr>
                                <td>
                                    <span style="font-weight: 800; color: #0a9368; font-size: 15px;">#{{ $appointment->token_number ?? '—' }}</span>
                                    <div style="font-size: 12px; font-weight: 600; color: #334155; margin-top: 2px;">
                                        {{ $appointment->doctor->user->name ?? 'Doctor On Duty' }}
                                    </div>
                                    <div style="font-size: 11px; color: #7b8798;">{{ $appointment->doctor->specialization ?? '' }}</div>
                                </td>
                                <td>
                                    <span style="font-weight: 700; color: #182236; font-size: 14px;">{{ $appointment->patient->name ?? 'Walk-in Patient' }}</span>
                                    <div style="font-size: 11px; color: #7b8798;">Ref: {{ $appointment->appointment_number }}</div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">{{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') : '' }}</div>
                                </td>
                                <td>
                                    <div style="display: flex; flex-wrap: wrap; gap: 6px; max-width: 280px;">
                                        @if($appointment->blood_pressure)
                                            <span style="background: #f1f5f9; color: #334155; padding: 2px 7px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                                BP: <strong>{{ $appointment->blood_pressure }}</strong>
                                            </span>
                                        @endif
                                        @if($appointment->temperature)
                                            <span style="background: #f1f5f9; color: #334155; padding: 2px 7px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                                Temp: <strong>{{ $appointment->temperature }}</strong>
                                            </span>
                                        @endif
                                        @if($appointment->weight)
                                            <span style="background: #f1f5f9; color: #334155; padding: 2px 7px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                                Weight: <strong>{{ $appointment->weight }}</strong>
                                            </span>
                                        @endif
                                        @if($appointment->pulse_rate)
                                            <span style="background: #f1f5f9; color: #334155; padding: 2px 7px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                                Pulse: <strong>{{ $appointment->pulse_rate }}</strong>
                                            </span>
                                        @endif
                                        @if(!$appointment->blood_pressure && !$appointment->temperature && !$appointment->weight && !$appointment->pulse_rate)
                                            <span style="color: #94a3b8; font-size: 12px; font-style: italic;">No vitals recorded</span>
                                        @endif
                                    </div>
                                </td>
                                <td style="max-width: 220px;">
                                    <div style="font-size: 12px; color: #475569; line-height: 1.4; word-break: break-word;">
                                        {{ $appointment->nurse_notes ?: '—' }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 12px; font-weight: 700; color: #0f172a;">
                                        {{ $appointment->approvedBy->name ?? 'Staff Nurse' }}
                                    </div>
                                    <div style="font-size: 11px; color: #7b8798;">
                                        {{ $appointment->nurse_approved_at ? $appointment->nurse_approved_at->format('M d, h:i A') : '—' }}
                                    </div>
                                </td>
                                <td style="text-align: right;">
                                    <span class="status-badge" style="background:#ecfdf5; color:#065f46; border: 1px solid #a7f3d0;">
                                        ✓ Ready for Doctor
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px 20px; color: #94a3b8; font-size: 13px;">
                                    No checked-in patients forwarded to doctors yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Interactive Alpine.js Vitals Entry & Acceptance Modal -->
    <div
        x-show="isOpen"
        x-cloak
        style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); padding: 16px;"
        @keydown.escape.window="closeModal()"
    >
        <div
            @click.outside="closeModal()"
            style="background: #ffffff; width: 100%; max-width: 580px; border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid #e2e8f0; overflow: hidden;"
        >
            <!-- Modal Header -->
            <div style="background: linear-gradient(135deg, #0a9368 0%, #087553 100%); color: #ffffff; padding: 20px 24px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; opacity: 0.9;">Pre-Consultation Nurse Triage</div>
                    <h3 style="margin: 4px 0 0; font-size: 19px; font-weight: 800;">Record Vitals &amp; Accept Patient</h3>
                </div>
                <button
                    type="button"
                    @click="closeModal()"
                    style="background: rgba(255,255,255,0.15); border: none; color: #ffffff; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 18px;"
                >
                    &times;
                </button>
            </div>

            <!-- Patient / Doctor Bar -->
            <div style="background: #f8fafc; border-bottom: 1px solid #edf2f7; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                <div>
                    <span style="color: #64748b;">Patient:</span>
                    <strong style="color: #0f172a; margin-left: 4px;" x-text="patient"></strong>
                    <span style="margin-left: 6px; background: #ecfdf5; color: #047857; font-weight: 700; padding: 2px 8px; border-radius: 999px; font-size: 11px;" x-text="'#' + token"></span>
                </div>
                <div>
                    <span style="color: #64748b;">Doctor:</span>
                    <strong style="color: #0f172a; margin-left: 4px;" x-text="doctor"></strong>
                </div>
            </div>

            <!-- Modal Form -->
            <form
                :action="'{{ url('/nurse/appointments') }}/' + appointmentId + '/approve'"
                method="POST"
                style="padding: 24px;"
            >
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Blood Pressure (mmHg)</label>
                        <input
                            type="text"
                            name="blood_pressure"
                            x-model="bp"
                            placeholder="e.g. 120/80"
                            style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; outline: none; box-sizing: border-box;"
                        >
                    </div>
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Temperature (°C or °F)</label>
                        <input
                            type="text"
                            name="temperature"
                            x-model="temperature"
                            placeholder="e.g. 36.8 °C or 98.4 °F"
                            style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; outline: none; box-sizing: border-box;"
                        >
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Weight (kg)</label>
                        <input
                            type="text"
                            name="weight"
                            x-model="weight"
                            placeholder="e.g. 68.5 kg"
                            style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; outline: none; box-sizing: border-box;"
                        >
                    </div>
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Pulse Rate (bpm)</label>
                        <input
                            type="text"
                            name="pulse_rate"
                            x-model="pulse"
                            placeholder="e.g. 74 bpm"
                            style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px; outline: none; box-sizing: border-box;"
                        >
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">Nurse Triage &amp; Clinical Notes</label>
                    <textarea
                        name="nurse_notes"
                        x-model="notes"
                        rows="3"
                        placeholder="Patient alert, seated, no acute distress. Chief complaints verified..."
                        style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13px; outline: none; box-sizing: border-box; resize: vertical;"
                    ></textarea>
                </div>

                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px;">
                    <button
                        type="button"
                        @click="closeModal()"
                        style="padding: 10px 18px; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer;"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        style="padding: 10px 22px; background: #0a9368; color: #ffffff; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(10, 147, 104, 0.25);"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Accept &amp; Forward to Doctor
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function triageModal() {
    return {
        isOpen: false,
        appointmentId: null,
        token: '',
        patient: '',
        doctor: '',
        bp: '',
        temperature: '',
        weight: '',
        pulse: '',
        notes: '',
        openModal(data) {
            this.appointmentId = data.id;
            this.token = data.token;
            this.patient = data.patient;
            this.doctor = data.doctor;
            this.bp = data.bp || '';
            this.temperature = data.temp || '';
            this.weight = data.weight || '';
            this.pulse = data.pulse || '';
            this.notes = data.notes || '';
            this.isOpen = true;
        },
        closeModal() {
            this.isOpen = false;
        }
    };
}
</script>
</x-staff-portal>
</body>
</html>