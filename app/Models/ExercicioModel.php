<?php
namespace App\Models;
use CodeIgniter\Model;

class ExercicioModel extends Model
{
    protected $table = 'exercicios';
    protected $primaryKey = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['nome','grupo_muscular','equipamento','descricao','video_url'];
}
