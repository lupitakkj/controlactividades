<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CutListProyecto extends Model
{
    protected $table = 'cutlist_proyectos';

    protected $fillable = ['usuario_id', 'nombre', 'descripcion', 'configuracion', 'version'];

    protected $casts = ['usuario_id' => 'integer', 'configuracion' => 'array', 'version' => 'integer'];

    public function propietario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function piezas(): HasMany
    {
        return $this->hasMany(CutListProyectoPieza::class, 'proyecto_id');
    }

    public function hojas(): HasMany
    {
        return $this->hasMany(CutListProyectoHoja::class, 'proyecto_id');
    }
}
