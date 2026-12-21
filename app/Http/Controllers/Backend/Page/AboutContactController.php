<?php

namespace App\Http\Controllers\Backend\Page;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SitePageSetting;
use Illuminate\Http\Request;

class AboutContactController extends Controller
{
    public function index(Request $request)
    {
        $pageSettings = SitePageSetting::current();
        $messages = ContactMessage::latest()->get();
        $unreadCount = $messages->where('is_read', false)->count();
        $activeTab = $request->get('tab', 'about');

        return view('backend.pages.index', compact('pageSettings', 'messages', 'unreadCount', 'activeTab'));
    }

    public function updateAbout(Request $request)
    {
        $data = $request->validate([
            'about_badge' => 'required|string|max:120',
            'about_title' => 'required|string|max:200',
            'about_intro' => 'nullable|string|max:2000',
            'about_mission_title' => 'required|string|max:200',
            'about_mission_body' => 'nullable|string|max:2000',
            'about_hero_image' => 'nullable|image|max:4096',
            'about_mission_image' => 'nullable|image|max:4096',
        ]);

        // Parse Features
        $fTitles = $request->input('feature_title', []);
        $fDescs = $request->input('feature_desc', []);
        $features = [];
        foreach ($fTitles as $i => $t) {
            if (trim((string) $t) !== '') {
                $features[] = ['title' => trim($t), 'desc' => trim((string) ($fDescs[$i] ?? ''))];
            }
        }

        // Parse Stats
        $sVals = $request->input('stat_value', []);
        $sLabs = $request->input('stat_label', []);
        $stats = [];
        foreach ($sVals as $i => $v) {
            if (trim((string) $v) !== '') {
                $stats[] = ['value' => trim($v), 'label' => trim((string) ($sLabs[$i] ?? ''))];
            }
        }

        // Parse Team
        $tNames = $request->input('team_name', []);
        $tRoles = $request->input('team_role', []);
        $tAvatars = $request->input('team_avatar', []);
        $team = [];
        foreach ($tNames as $i => $n) {
            if (trim((string) $n) !== '') {
                $team[] = [
                    'name' => trim($n),
                    'role' => trim((string) ($tRoles[$i] ?? 'Team Member')),
                    'avatar' => trim((string) ($tAvatars[$i] ?? '/frontend/assets/avatar-1.png')) ?: '/frontend/assets/avatar-1.png',
                ];
            }
        }

        $data['about_features'] = $features;
        $data['about_stats'] = $stats;
        $data['about_team'] = $team;

                if ($request->hasFile('about_hero_image')) {
            $data['about_hero_image'] = '/storage/' . $request->file('about_hero_image')->store('pages/about', 'public');
        } else {
            unset($data['about_hero_image']);
        }
        if ($request->hasFile('about_mission_image')) {
            $data['about_mission_image'] = '/storage/' . $request->file('about_mission_image')->store('pages/about', 'public');
        } else {
            unset($data['about_mission_image']);
        }

        SitePageSetting::current()->update($data);
        SitePageSetting::flushCache();

        return redirect()->route('admin.pages.index', ['tab' => 'about'])
            ->with('success', 'About Us page content updated successfully.');
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'contact_title' => 'required|string|max:180',
            'contact_subtitle' => 'nullable|string|max:1000',
            'contact_address' => 'required|string|max:255',
            'contact_email' => 'required|email|max:160',
            'contact_phone' => 'required|string|max:80',
            'contact_hours' => 'nullable|string|max:160',
            'contact_map_embed' => 'nullable|string|max:1000',
        ]);

                if ($request->hasFile('about_hero_image')) {
            $data['about_hero_image'] = '/storage/' . $request->file('about_hero_image')->store('pages/about', 'public');
        } else {
            unset($data['about_hero_image']);
        }
        if ($request->hasFile('about_mission_image')) {
            $data['about_mission_image'] = '/storage/' . $request->file('about_mission_image')->store('pages/about', 'public');
        } else {
            unset($data['about_mission_image']);
        }

        SitePageSetting::current()->update($data);
        SitePageSetting::flushCache();

        return redirect()->route('admin.pages.index', ['tab' => 'contact'])
            ->with('success', 'Contact page details updated successfully.');
    }

    public function toggleRead(ContactMessage $message)
    {
        $message->update(['is_read' => !$message->is_read]);
        return redirect()->route('admin.pages.index', ['tab' => 'messages'])
            ->with('success', 'Message status updated.');
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.pages.index', ['tab' => 'messages'])
            ->with('success', 'Message deleted.');
    }
}
