<?php

namespace App\Services\Finance;

use App\Models\Project;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Support\Str;

class QuotationWorkflowService
{
    public function create(array $data, ?User $actor = null): Quotation
    {
        $payload = $this->buildPayload($data);
        $payload['quotation_number'] = $payload['quotation_number'] ?: $this->generateQuotationNumber();
        $payload['created_by'] = $actor?->id;

        return Quotation::create($payload)->fresh(['client', 'project', 'createdBy']);
    }

    public function update(Quotation $quotation, array $data): Quotation
    {
        $quotation->update($this->buildPayload($data, $quotation));

        return $quotation->fresh(['client', 'project', 'createdBy']);
    }

    private function buildPayload(array $data, ?Quotation $quotation = null): array
    {
        $project = null;
        if (!empty($data['project_id'])) {
            $project = Project::query()->find($data['project_id']);
        }

        $subtotal = (float) ($data['subtotal'] ?? 0);
        $discountAmount = (float) ($data['discount_amount'] ?? 0);
        $projectTitle = trim((string) ($data['project_title'] ?? ''));
        $projectDescription = trim((string) ($data['project_description'] ?? ''));
        $technologiesSummary = trim((string) ($data['technologies_summary'] ?? ''));

        return [
            'quotation_number' => $data['quotation_number'] ?? $quotation?->quotation_number,
            'client_id' => $data['client_id'],
            'project_id' => $data['project_id'] ?: null,
            'promotion_id' => $data['promotion_id'] ?? $quotation?->promotion_id,
            'quotation_date' => $data['quotation_date'],
            'valid_until' => $data['valid_until'] ?? null,
            'status' => $data['status'],
            'project_title' => $projectTitle !== '' ? $projectTitle : ($project?->title ?? $quotation?->project_title),
            'project_description' => $projectDescription !== '' ? $projectDescription : ($project?->description ?? $quotation?->project_description),
            'technologies_summary' => $technologiesSummary !== '' ? $technologiesSummary : ($project?->technologies_summary ?? $quotation?->technologies_summary),
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_amount' => (float) ($data['total_amount'] ?? max($subtotal - $discountAmount, 0)),
            'notes' => $data['notes'] ?? null,
            'terms_and_conditions' => $data['terms_and_conditions'] ?? null,
        ];
    }

    private function generateQuotationNumber(): string
    {
        return 'QUO-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
    }
}
