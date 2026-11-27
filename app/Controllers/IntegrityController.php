<?php
declare(strict_types=1);

namespace Reprolog\Controllers;

use Reprolog\Core\Request;
use Reprolog\Core\Response;
use Reprolog\Core\View;
use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;
use Reprolog\Models\VerificationRun;
use Reprolog\Services\IntegrityService;

/**
 * Verification Center Controller
 * Manages full cryptographic ledger verification, scoped experiment audits,
 * and historical run reviews.
 */
class IntegrityController
{
    public function index(Request $request): string
    {
        $latestGlobal = VerificationRun::latest('global');
        $recentRuns = VerificationRun::recent(15);
        $totalEvents = IntegrityEvent::count();
        $experiments = Experiment::all([], 'title', 'ASC');

        return View::render('integrity/index', [
            'title' => 'Verification Center — Cryptographic Ledger Integrity',
            'latestGlobal' => $latestGlobal,
            'recentRuns' => $recentRuns,
            'totalEvents' => $totalEvents,
            'experiments' => $experiments,
        ]);
    }

    public function verifyGlobal(Request $request): mixed
    {
        $result = IntegrityService::verifyGlobalLedger();

        if ($request->isAjax()) {
            return (new Response())->json([
                'success' => true,
                'result' => $result,
            ]);
        }

        if ($result['status'] === 'VERIFIED') {
            flash('success', "Cryptographic verification successful: All {$result['events_examined']} ledger events form an unbroken SHA-256 hash chain.");
        } elseif ($result['status'] === 'NOT YET VERIFIED') {
            flash('warning', 'Ledger is currently empty. No events to verify.');
        } else {
            flash('danger', "VERIFICATION FAILED: {$result['failure_reason']}");
        }

        redirect('/integrity');
    }

    public function verifyExperiment(Request $request, array $params): mixed
    {
        $id = (int)($params['id'] ?? $request->input('experiment_id', 0));
        $exp = Experiment::findById($id);

        if (!$exp) {
            if ($request->isAjax()) {
                return (new Response())->json(['success' => false, 'error' => 'Experiment not found.'], 404);
            }
            flash('danger', 'Experiment not found.');
            redirect('/integrity');
        }

        $result = IntegrityService::verifyExperiment($id);

        if ($request->isAjax()) {
            return (new Response())->json([
                'success' => true,
                'result' => $result,
                'experiment' => [
                    'id' => $exp['id'],
                    'uuid' => $exp['uuid'],
                    'title' => $exp['title'],
                ],
            ]);
        }

        if ($result['status'] === 'VERIFIED') {
            flash('success', "Experiment {$exp['uuid']} provenance verified: {$result['events_examined']} events verified unbroken.");
        } else {
            flash('danger', "Verification failed for {$exp['uuid']}: {$result['failure_reason']}");
        }

        redirect('/experiments/' . $id);
    }
}
