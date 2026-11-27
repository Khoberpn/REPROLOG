<?php
declare(strict_types=1);

namespace Reprolog\Controllers;

use Reprolog\Core\Request;
use Reprolog\Core\Response;
use Reprolog\Core\View;
use Reprolog\Models\Experiment;
use Reprolog\Models\IntegrityEvent;

/**
 * Audit Trail Controller
 */
class AuditController
{
    public function index(Request $request): string
    {
        $type = $request->query('type', 'all');
        $expId = $request->query('experiment_id') ? (int)$request->query('experiment_id') : null;
        $page = max(1, (int)$request->query('page', 1));
        $perPage = 25;
        $offset = ($page - 1) * $perPage;

        $events = IntegrityEvent::all($perPage, $offset, $type, $expId);
        $totalEvents = IntegrityEvent::count($type, $expId);
        $totalPages = max(1, (int)ceil($totalEvents / $perPage));

        $experiments = Experiment::all([], 'title', 'ASC');

        return View::render('audit/index', [
            'title' => 'Append-Only Audit Trail — REPROLOG',
            'events' => $events,
            'totalEvents' => $totalEvents,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'selectedType' => $type,
            'selectedExperimentId' => $expId,
            'experiments' => $experiments,
        ]);
    }

    public function show(Request $request, array $params): mixed
    {
        $id = (int)($params['id'] ?? 0);
        $event = IntegrityEvent::findById($id);

        if (!$event) {
            if ($request->isAjax()) {
                return (new Response())->json(['success' => false, 'error' => 'Event not found.'], 404);
            }
            flash('danger', 'Event not found.');
            redirect('/audit');
        }

        $decodedPayload = json_decode($event['event_payload'], true) ?: $event['event_payload'];
        $event['payload_data'] = $decodedPayload;

        if ($request->isAjax()) {
            return (new Response())->json([
                'success' => true,
                'event' => $event,
            ]);
        }

        return View::render('audit/show', [
            'title' => "Ledger Event #{$event['sequence_number']} — {$event['event_type']}",
            'event' => $event,
        ]);
    }
}
