<?php

namespace App\Providers;

use App\Models\AlumniPrivacyCleanupBatch;
use App\Models\Announcement;
use App\Models\HelpTicket;
use App\Models\LegalDocument;
use App\Models\StudentRegistrationLink;
use App\Policies\AlumniPrivacyCleanupPolicy;
use App\Policies\AnnouncementPolicy;
use App\Policies\HelpTicketPolicy;
use App\Policies\LegalDocumentPolicy;
use App\Policies\StudentRegistrationLinkPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        HelpTicket::class => HelpTicketPolicy::class,
        Announcement::class => AnnouncementPolicy::class,
        StudentRegistrationLink::class => StudentRegistrationLinkPolicy::class,
        AlumniPrivacyCleanupBatch::class => AlumniPrivacyCleanupPolicy::class,
        LegalDocument::class => LegalDocumentPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
