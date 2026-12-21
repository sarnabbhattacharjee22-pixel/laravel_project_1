@extends('backend.layout')

@section('backend_content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">About Us &amp; Contact Management</h4>
            <p class="text-muted mb-0">Dynamically manage storefront About Us content, Contact info, and customer inquiries.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('frontend.about') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-link-external me-1"></i> View /about
            </a>
            <a href="{{ route('frontend.contact') }}" target="_blank" class="btn btn-outline-success btn-sm">
                <i class="bx bx-link-external me-1"></i> View /contact
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <ul class="nav nav-pills mb-4 gap-1" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'about' ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-about" role="tab">
                <i class="bx bx-info-circle me-1"></i> About Us Content
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'contact' ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-contact" role="tab">
                <i class="bx bx-map me-1"></i> Contact Details &amp; Map
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'messages' ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-messages" role="tab">
                <i class="bx bx-envelope me-1"></i> Contact Messages
                @if($unreadCount > 0)<span class="badge bg-danger ms-1">{{ $unreadCount }}</span>@endif
            </a>
        </li>
    </ul>

    <div class="tab-content p-0">
        {{-- TAB 1: ABOUT US --}}
        <div class="tab-pane fade {{ $activeTab === 'about' ? 'show active' : '' }}" id="tab-about" role="tabpanel">
            <form action="{{ route('admin.pages.about.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">Hero &amp; Story</h5></div>
                            <div class="card-body row g-3">
                                <div class="col-md-5">
                                    <label class="form-label">BADGE TEXT</label>
                                    <input type="text" name="about_badge" class="form-control" value="{{ $pageSettings->about_badge }}" required>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label">MAIN HEADING *</label>
                                    <input type="text" name="about_title" class="form-control" value="{{ $pageSettings->about_title }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">INTRO DESCRIPTION</label>
                                    <textarea name="about_intro" rows="3" class="form-control">{{ $pageSettings->about_intro }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">MISSION HEADING *</label>
                                    <input type="text" name="about_mission_title" class="form-control" value="{{ $pageSettings->about_mission_title }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">MISSION DETAILS</label>
                                    <textarea name="about_mission_body" rows="3" class="form-control">{{ $pageSettings->about_mission_body }}</textarea></div>
                                <div class="col-md-6">
                                    <label class="form-label">HERO IMAGE (OPTIONAL UPLOAD)</label>
                                    <input type="file" name="about_hero_image" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">MISSION IMAGE (OPTIONAL UPLOAD)</label>
                                    <input type="file" name="about_mission_image" class="form-control" accept="image/*">
                                </div>
<div class="d-none">
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">Key Features (4 Highlights)</h5></div>
                            <div class="card-body">
                                @foreach($pageSettings->about_features ?? [] as $feat)
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-4"><input type="text" name="feature_title[]" class="form-control form-control-sm" value="{{ $feat['title'] }}" placeholder="Title"></div>
                                        <div class="col-md-8"><input type="text" name="feature_desc[]" class="form-control form-control-sm" value="{{ $feat['desc'] }}" placeholder="Description"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">Store Counters / Stats</h5></div>
                            <div class="card-body">
                                @foreach($pageSettings->about_stats ?? [] as $st)
                                    <div class="row g-2 mb-2">
                                        <div class="col-4"><input type="text" name="stat_value[]" class="form-control form-control-sm" value="{{ $st['value'] }}" placeholder="25k+"></div>
                                        <div class="col-8"><input type="text" name="stat_label[]" class="form-control form-control-sm" value="{{ $st['label'] }}" placeholder="Happy Customers"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header"><h5 class="mb-0">Team Members</h5></div>
                            <div class="card-body">
                                @foreach($pageSettings->about_team ?? [] as $tm)
                                    <div class="row g-2 mb-2">
                                        <div class="col-4"><input type="text" name="team_name[]" class="form-control form-control-sm" value="{{ $tm['name'] }}" placeholder="Name"></div>
                                        <div class="col-4"><input type="text" name="team_role[]" class="form-control form-control-sm" value="{{ $tm['role'] }}" placeholder="Role"></div>
                                        <div class="col-4"><input type="text" name="team_avatar[]" class="form-control form-control-sm" value="{{ $tm['avatar'] }}" placeholder="/frontend/assets/avatar-1.png"></div>
                                    </div>
                                @endforeach
                                <button type="submit" class="btn btn-primary w-100 mt-3">
                                    <i class="bx bx-save me-1"></i> Save About Us Content
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- TAB 2: CONTACT INFO --}}
        <div class="tab-pane fade {{ $activeTab === 'contact' ? 'show active' : '' }}" id="tab-contact" role="tabpanel">
            <form action="{{ route('admin.pages.contact.update') }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header"><h5 class="mb-0">Store Contact Information &amp; Map</h5></div>
                    <div class="card-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label">FORM HEADING *</label>
                            <input type="text" name="contact_title" class="form-control" value="{{ $pageSettings->contact_title }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">BUSINESS HOURS</label>
                            <input type="text" name="contact_hours" class="form-control" value="{{ $pageSettings->contact_hours }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">SUBTITLE / INTRO</label>
                            <textarea name="contact_subtitle" rows="2" class="form-control">{{ $pageSettings->contact_subtitle }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">STORE ADDRESS *</label>
                            <input type="text" name="contact_address" class="form-control" value="{{ $pageSettings->contact_address }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">SUPPORT EMAIL *</label>
                            <input type="email" name="contact_email" class="form-control" value="{{ $pageSettings->contact_email }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">PHONE NUMBER *</label>
                            <input type="text" name="contact_phone" class="form-control" value="{{ $pageSettings->contact_phone }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">GOOGLE MAPS EMBED SRC URL</label>
                            <input type="url" name="contact_map_embed" class="form-control" value="{{ $pageSettings->contact_map_embed }}" placeholder="https://www.google.com/maps?q=Chattogram&output=embed">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Save Contact Settings</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- TAB 3: CONTACT MESSAGES INBOX --}}
        <div class="tab-pane fade {{ $activeTab === 'messages' ? 'show active' : '' }}" id="tab-messages" role="tabpanel">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Customer Inquiries ({{ $messages->count() }})</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Status</th><th>Sender</th><th>Subject &amp; Message</th><th>Received</th><th>Actions</th></tr></thead>
                        <tbody>
                            @forelse($messages as $msg)
                                <tr class="{{ !$msg->is_read ? 'table-light fw-semibold' : '' }}">
                                    <td><span class="badge bg-label-{{ $msg->is_read ? 'secondary' : 'success' }}">{{ $msg->is_read ? 'Read' : 'New' }}</span></td>
                                    <td>
                                        <div>{{ $msg->name }}</div>
                                        <small class="text-muted">{{ $msg->email }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $msg->subject }}</div>
                                        <small class="text-muted fw-normal">{{ $msg->message }}</small>
                                    </td>
                                    <td class="small text-nowrap">{{ $msg->created_at->diffForHumans() }}</td>
                                    <td class="d-flex gap-1">
                                        <form action="{{ route('admin.pages.messages.toggle', $msg) }}" method="POST">@csrf<button class="btn btn-xs btn-outline-primary">{{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}</button></form>
                                        <form action="{{ route('admin.pages.messages.delete', $msg) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-xs btn-outline-danger">Delete</button></form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No contact messages yet. Submissions from /contact will appear here.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
