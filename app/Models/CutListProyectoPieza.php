<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CutListProyectoPieza extends Model
{
    protected $table = 'cutlist_proyecto_piezas';

    protected $fillable = ['clave_local', 'largo', 'ancho', 'cantidad', 'material_id', 'material_nombre', 'material_espesor', 'etiqueta', 'direccion_grano', 'permitir_rotacion'];

    protected $casts = ['clave_local' => 'integer', 'largo' => 'float', 'ancho' => 'float', 'cantidad' => 'integer', 'material_id' => 'integer', 'material_espesor' => 'float', 'permitir_rotacion' => 'boolean'];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(CutListProyecto::class, 'proyecto_id');
    }
}
