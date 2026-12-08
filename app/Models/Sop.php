<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\SopAudienceScope;

class Sop extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'slug',
        'description',
        'version',
        'source_pdf',
        'pdf_total_pages',
        'source_pdf_original_name',
        'pdf_process_status',
        'pdf_processed_at',
        'pdf_processing_error',
        'thumbnail',
        'status',
        'audience_scope',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'audience_scope' => SopAudienceScope::class,
            'pdf_processed_at' => 'datetime',
        ];

    }

    public function audiences(): HasMany
    {
        return $this->hasMany(
            SopAudience::class
        );
    }

    public function sections(): HasMany
    {
        return $this->hasMany(
            SopSection::class
        )->orderBy('sort_order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function scopeForUser(
    $query,
    User $user
    ) {
        /*
        |--------------------------------------------------------------------------
        | ADMIN TIDAK MENGGUNAKAN FILTER INI
        |--------------------------------------------------------------------------
        */

        if (
            !$user->store
            ||
            !$user->crewDivision
        ) {
            return $query->whereRaw('1 = 0');
        }


        $conceptId =
            $user->store->store_concept_id;

        $divisionId =
            $user->crew_division_id;

        $divisionCode =
            strtoupper(
                (string) $user->crewDivision->code
            );


        return $query
            ->where(
                'status',
                'published'
            )
            ->where(
                function ($query) use (
                    $conceptId,
                    $divisionId,
                    $divisionCode
                ) {

                    /*
                    |--------------------------------------------------------------------------
                    | SEMUA CREW
                    |--------------------------------------------------------------------------
                    */

                    $query->where(
                        'audience_scope',
                        'all'
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | SEMUA PRODUKSI
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $divisionCode === 'PRODUCTION'
                    ) {
                        $query->orWhere(
                            'audience_scope',
                            'production'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | SEMUA OPERASIONAL
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $divisionCode === 'OPERATIONAL'
                    ) {
                        $query->orWhere(
                            'audience_scope',
                            'operational'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | CUSTOM
                    |--------------------------------------------------------------------------
                    */

                    $query->orWhere(
                        function ($custom) use (
                            $conceptId,
                            $divisionId
                        ) {

                            $custom
                                ->where(
                                    'audience_scope',
                                    'custom'
                                )
                                ->whereHas(
                                    'audiences',
                                    function ($audience) use (
                                        $conceptId,
                                        $divisionId
                                    ) {

                                        $audience
                                            ->where(
                                                'store_concept_id',
                                                $conceptId
                                            )
                                            ->where(
                                                'crew_division_id',
                                                $divisionId
                                            );
                                    }
                                );
                        }
                    );
                }
            );
    }

        public function video(): HasOne
        {
            return $this->hasOne(SopVideo::class);
        }


}