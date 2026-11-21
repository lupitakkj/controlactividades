<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CutListProyectoHoja extends Model
{
    protected $table = 'cutlist_proyecto_hojas';

    protected $fillable = ['clave_local', 'largo', 'ancho', 'cantidad', 'material_id', 'material_nombre', 'material_espesor', 'etiqueta', 'peso_valor', 'peso_unidad'];

    protected $casts = ['clave_local' => 'integer', 'largo' => 'float', 'ancho' => 'float', 'cantidad' => 'integer', 'material_id' => 'integer', 'material_espesor' => 'float', 'peso_valor' => 'float'];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(CutListProyecto::class, 'proyecto_id');
    }
}
