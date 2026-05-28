<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\BookKeepingBacklog;
use App\Models\BookKeepingCtfiling;
use App\Models\BookKeepingService;
use App\Models\BookKeepingVatfiling;
use App\Models\BusinessSetupNewToCountry;
use App\Models\BusinessSetupUaeResident;
use App\Models\Client;
use App\Models\CompanyBankAccountFreezone;
use App\Models\CompanyBankAccountMainland;
use App\Models\ConversationParticipant;
use App\Models\CorporateTaxRegistration;
use App\Models\CorporateTaxReturnFiling;
use App\Models\CustomRegistration;
use App\Models\GoAmlRegistration;
use App\Models\Message;
use App\Models\TradeLicenseRenewal;
use App\Models\VatRegistration;
use App\Models\VatReturnFiling;
use App\Models\VisaApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClientDashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user instanceof Client) {
            return response()->json(['message' => 'Forbidden: client token required.'], 403);
        }

        $clientId = $user->id;

        $registrations = [
            ['key' => 'vat',           'label' => 'VAT Registration',            'count' => VatRegistration::where('client_id', $clientId)->count()],
            ['key' => 'corporate_tax', 'label' => 'Corporate Tax Registration', 'count' => CorporateTaxRegistration::where('client_id', $clientId)->count()],
            ['key' => 'custom',        'label' => 'Custom Registration',        'count' => CustomRegistration::where('client_id', $clientId)->count()],
            ['key' => 'goaml',         'label' => 'GoAML Registration',         'count' => GoAmlRegistration::where('client_id', $clientId)->count()],
        ];

        $filings = [
            ['key' => 'vat_return', 'label' => 'VAT Return Filing',           'count' => VatReturnFiling::where('client_id', $clientId)->count()],
            ['key' => 'ct_return',  'label' => 'Corporate Tax Return Filing', 'count' => CorporateTaxReturnFiling::where('client_id', $clientId)->count()],
            ['key' => 'audit',      'label' => 'Audit',                       'count' => Audit::where('client_id', $clientId)->count()],
        ];

        $businessSetup = [
            ['key' => 'new_to_country', 'label' => 'New to Country',         'count' => BusinessSetupNewToCountry::where('client_id', $clientId)->count()],
            ['key' => 'uae_resident',   'label' => 'UAE Resident',           'count' => BusinessSetupUaeResident::where('client_id', $clientId)->count()],
            ['key' => 'trade_license',  'label' => 'Trade License Renewal',  'count' => TradeLicenseRenewal::where('client_id', $clientId)->count()],
            ['key' => 'bank_mainland',  'label' => 'Bank Account Mainland',  'count' => CompanyBankAccountMainland::where('client_id', $clientId)->count()],
            ['key' => 'bank_freezone',  'label' => 'Bank Account Freezone',  'count' => CompanyBankAccountFreezone::where('client_id', $clientId)->count()],
            ['key' => 'visa',           'label' => 'Visa Application',       'count' => VisaApplication::where('client_id', $clientId)->count()],
        ];

        $bookKeeping = [
            ['key' => 'backlog',    'label' => 'Backlog',    'count' => BookKeepingBacklog::where('client_id', $clientId)->count()],
            ['key' => 'services',   'label' => 'Services',   'count' => BookKeepingService::where('client_id', $clientId)->count()],
            ['key' => 'vatfiling',  'label' => 'VAT Filing', 'count' => BookKeepingVatfiling::where('client_id', $clientId)->count()],
            ['key' => 'ctfiling',   'label' => 'CT Filing',  'count' => BookKeepingCtfiling::where('client_id', $clientId)->count()],
        ];

        $summary = [
            ['label' => 'Total Registrations',    'value' => array_sum(array_column($registrations, 'count'))],
            ['label' => 'Total Filings',          'value' => array_sum(array_column($filings, 'count'))],
            ['label' => 'Business Setup Items',   'value' => array_sum(array_column($businessSetup, 'count'))],
            ['label' => 'Book Keeping Items',     'value' => array_sum(array_column($bookKeeping, 'count'))],
        ];

        $vatStatus = VatRegistration::where('client_id', $clientId)->value('status');

        $myParticipations = ConversationParticipant::where('participant_type', Client::class)
            ->where('participant_id', $clientId)
            ->get(['conversation_id', 'last_read_at']);

        $unreadMessages = 0;
        foreach ($myParticipations as $cp) {
            $q = Message::where('conversation_id', $cp->conversation_id)
                ->where(function ($q) use ($clientId) {
                    $q->where('sender_type', '!=', Client::class)
                      ->orWhere('sender_id', '!=', $clientId);
                });
            if ($cp->last_read_at) {
                $q->where('created_at', '>', $cp->last_read_at);
            }
            $unreadMessages += $q->count();
        }

        $recentMessages = Message::whereIn('conversation_id', $myParticipations->pluck('conversation_id'))
            ->with('sender:id,name')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn ($m) => [
                'id'          => $m->id,
                'preview'     => Str::limit($m->body, 60),
                'created_at'  => optional($m->created_at)->toISOString(),
                'mine'        => $m->sender_type === Client::class && (int) $m->sender_id === (int) $clientId,
                'sender_name' => optional($m->sender)->name,
            ]);

        return response()->json([
            'profile' => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'phone'      => $user->phone,
                'created_at' => $user->created_at,
            ],
            'summary'         => $summary,
            'vat_status'      => $vatStatus,
            'unread_messages' => $unreadMessages,
            'recent_messages' => $recentMessages,
            'registrations'   => $registrations,
            'filings'         => $filings,
            'business_setup'  => $businessSetup,
            'book_keeping'    => $bookKeeping,
        ]);
    }
}
