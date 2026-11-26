<?php

namespace App\Http\Controllers;
use App\Models\EmailCampaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailCampaignController extends Controller
{
    public function index()
    {
        $campaigns = EmailCampaign::with('creator')
            ->withCount('recipients')
            ->latest()
            ->paginate(15);

        return view('marketing.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('marketing.campaigns.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'draft';

        EmailCampaign::create($validated);

        return redirect()
            ->route('marketing.campaigns.index')
            ->with('success', 'Campaña guardada como borrador.');
    }

    public function edit(EmailCampaign $campaign)
    {
        if ($campaign->status !== 'draft') {
            return redirect()
                ->route('marketing.campaigns.index')
                ->with('error', 'Solo puedes editar campañas en borrador.');
        }

        return view('marketing.campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, EmailCampaign $campaign)
    {
        if ($campaign->status !== 'draft') {
            return redirect()
                ->route('marketing.campaigns.index')
                ->with('error', 'Solo puedes modificar campañas en borrador.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $campaign->update($validated);

        return redirect()
            ->route('marketing.campaigns.index')
            ->with('success', 'Campaña actualizada correctamente.');
    }

    public function destroy(EmailCampaign $campaign)
    {
        if ($campaign->status !== 'draft') {
            return redirect()
                ->route('marketing.campaigns.index')
                ->with('error', 'Solo puedes eliminar campañas en borrador.');
        }

        $campaign->delete();

        return redirect()
            ->route('marketing.campaigns.index')
            ->with('success', 'Campaña eliminada correctamente.');
    }
}
