<?php
declare(strict_types=1);

namespace Reprolog\Controllers;

use Reprolog\Core\Request;
use Reprolog\Core\View;
use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Models\VerificationRun;

/**
 * Command Center — Scientific Operations Overview Controller
 */
class DashboardController
{
    public function index(Request $request): string
    {
        $statusCounts = Experiment::countByStatus();
        $totalEvents = IntegrityEvent::count();
        $recentExperiments = Experiment::recent(6);
        $recentEvents = IntegrityEvent::all(8);
        $latestVerification = VerificationRun::latest('global');

        return View::render('dashboard/index', [
            'title' => 'Command Center — Scientific Operations Overview',
            'statusCounts' => $statusCounts,
            'totalEvents' => $totalEvents,
            'recentExperiments' => $recentExperiments,
            'recentEvents' => $recentEvents,
            'latestVerification' => $latestVerification,
        ]);
    }
}
