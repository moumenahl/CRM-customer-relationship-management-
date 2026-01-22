<?php
namespace App\Services;

use App\Models\Lead;
use App\Models\Person;
use App\Models\Pipeline;
use App\Models\Stage;
use Illuminate\Support\Facades\DB;
use Exception;

class LeadService
{
   /**
 * Create a new Lead in the system.
 *
 * This method handles:
 * 1. Resolving the associated Person (create if not exists)
 * 2. Resolving the Pipeline and Stage (default or from Kanban)
 * 3. Creating the Lead with all associated data
 *
 * @param array $data Validated request data
 * @return Lead Newly created Lead model
 * @throws \Exception If any error occurs during creation
 */
public function createLead(array $data): Lead
{
    try {
        return DB::transaction(function () use ($data) {

            // -------------------------------
            // 1.Resolve Person
            // -------------------------------
            // If 'person_id' exists, use it; otherwise create a new Person
            $personId = $this->resolvePerson($data);

            // -------------------------------
            // 2. Resolve Pipeline & Stage
            // -------------------------------
            // If 'pipeline_id' and 'stage_id' provided (Kanban flow),
            // use them; otherwise use default pipeline and first stage
            [$pipelineId, $stageId] = $this->resolvePipelineStage($data);

            // -------------------------------
            // 3.Create Lead
            // -------------------------------
            return Lead::create([
                'title'               => $data['title'],                       // Lead title
                'description'         => $data['description'] ?? null,        // Optional description
                'lead_value'          => $data['lead_value'] ?? null,         // Optional expected value
                'expected_close_date' => $data['expected_close_date'] ?? null, // Optional close date

                'source_id'      => $data['source_id'],      // Source drop-down reference
                'type_id'        => $data['type_id'],        // Type drop-down reference
                'sales_owner_id' => $data['sales_owner_id'], // Assigned sales owner
                'person_id'      => $personId,               // Associated person

                'pipeline_id' => $pipelineId, // Pipeline the lead belongs to
                'stage_id'    => $stageId,    // Stage within the pipeline
            ]);
        });
    } catch (\Throwable $e) {
        // Rethrow exception for controller to handle
        throw new \Exception("Lead creation failed: " . $e->getMessage());
    }
}
/**
 * Resolve the Person for the Lead.
 *
 * If 'person_id' exists, return it.
 * Otherwise, create a new Person with emails and phones from the 'person' object.
 *
 * @param array $data
 * @return int Person ID
 */
private function resolvePerson(array $data): int
{
    // Use existing Person if ID provided
    if (!empty($data['person_id'])) {
        return $data['person_id'];
    }

    // Ensure 'person' object exists in the request
    $personData = $data['person'] ?? [];

    // Create new Person
    $person = Person::create([
        'name'           => $personData['name'],           // Person's name
        'sales_owner_id' => $data['sales_owner_id'],       // Assign sales owner
    ]);

    // Create associated emails (work/home) from person.emails
    foreach ($personData['emails'] ?? [] as $email) {
        $person->emails()->create([
            'email' => $email['email'],
            'type'  => $email['type'] ?? 'Work',
        ]);
    }

    // Create associated phones (work/home) from person.phones
    foreach ($personData['phones'] ?? [] as $phone) {
        $person->phones()->create([
            'phone_number' => $phone['phone_number'],
            'type'         => $phone['type'] ?? 'Work',
        ]);
    }

    return $person->id;
}


/**
 * Resolve the Pipeline and Stage for the lead.
 *
 * If 'pipeline_id' and 'stage_id' provided (Kanban flow), use them.
 * Otherwise, use default pipeline and first stage (normal flow).
 *
 * @param array $data
 * @return array [pipeline_id, stage_id]
 */
private function resolvePipelineStage(array $data): array
{
    // Kanban flow
    if (!empty($data['pipeline_id']) && !empty($data['stage_id'])) {

        $stage = Stage::where('id', $data['stage_id'])
            ->where('pipeline_id', $data['pipeline_id'])
            ->firstOrFail();

        return [$data['pipeline_id'], $stage->id];
    }

    // Normal flow → use default pipeline
    $pipeline = Pipeline::where('is_default', true)->firstOrFail();

    $stage = $pipeline->stages()
        ->orderBy('order_index')
        ->firstOrFail();

    return [$pipeline->id, $stage->id];
    }
    /**
     * List Leads for Kanban / Search
     */
    public function getLeads(array $filters)
    {
        $query = Lead::with(['person','person.emails','person.phones','source','type','salesOwner','pipeline','stage']);

        if (!empty($filters['pipeline_id'])) {
            $query->where('pipeline_id', $filters['pipeline_id']);
        }

        if (!empty($filters['stage_id'])) {
            $query->where('stage_id', $filters['stage_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title','like',"%$search%")
                  ->orWhereHas('person', fn($q2) => $q2->where('name','like',"%$search%"));
            });
        }

        return $query->get();
    }

    /**
     * Move Lead to another Stage / Pipeline
     */
    public function moveLead(int $id, int $pipelineId, int $stageId): Lead
    {
        return DB::transaction(function() use ($id, $pipelineId, $stageId) {
            $lead = Lead::findOrFail($id);

            $stage = Stage::where('id', $stageId)
                          ->where('pipeline_id', $pipelineId)
                          ->firstOrFail();

            $lead->update([
                'pipeline_id' => $pipelineId,
                'stage_id' => $stage->id,
            ]);

            return $lead->fresh();
        });
    }

    /**
     * Get Lead by ID with relations
     */
    public function getLeadById(int $id): Lead
    {
        return Lead::with(['person','person.emails','person.phones','source','type','salesOwner','pipeline','stage'])
                    ->findOrFail($id);
    }

    /**
     * Update Lead + Person + Emails + Phones
     */
    public function updateLead(int $id, array $data): Lead
    {
        return DB::transaction(function() use ($id, $data) {

            $lead = Lead::findOrFail($id);

            // -------------------------------
            // 1. Update Person
            // -------------------------------
            if (!empty($data['person'])) {
                $person = $lead->person;
                $personData = $data['person'];

                $person->update(['name' => $personData['name']]);

                // Emails
                foreach ($personData['emails'] as $emailData) {
                    if (!empty($emailData['id'])) {
                        $email = $person->emails()->find($emailData['id']);
                        if ($email) $email->update($emailData);
                    } else {
                        $person->emails()->create($emailData);
                    }
                }

                // Phones
                foreach ($personData['phones'] as $phoneData) {
                    if (!empty($phoneData['id'])) {
                        $phone = $person->phones()->find($phoneData['id']);
                        if ($phone) $phone->update($phoneData);
                    } else {
                        $person->phones()->create($phoneData);
                    }
                }
            }

            // -------------------------------
            // 2. Update Lead fields
            // -------------------------------
            $leadFields = [
                'title','description','lead_value','expected_close_date',
                'source_id','type_id','sales_owner_id','pipeline_id','stage_id'
            ];

            foreach ($leadFields as $field) {
                if (isset($data[$field])) $lead->$field = $data[$field];
            }

            $lead->save();

            return $lead->fresh();
        });
    }
    /**
 * Delete a Lead and all associated Activities
 *
 * @param int $id Lead ID
 * @return bool
 * @throws \Exception
 */
public function deleteLead(int $id): bool
{
    return DB::transaction(function() use ($id) {

        $lead = Lead::with('activities')->findOrFail($id);

        // Delete all activities linked to this Lead
        foreach ($lead->activities as $activity) {
            $activity->delete();
        }

        // Delete the lead itself
        $lead->delete();

        return true;
    });
}

}