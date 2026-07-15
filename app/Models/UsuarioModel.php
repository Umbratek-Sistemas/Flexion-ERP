<?php
// app/Models/UsuarioModel.php
namespace App\Models;
use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nome','email','senha','perfil','avatar','ativo'];
    protected $useTimestamps = true;
    protected $beforeInsert = ['hashSenha'];
    protected $beforeUpdate = ['hashSenha'];

    protected function hashSenha(array $data): array
    {
        if (!empty($data['data']['senha'])) {
            $data['data']['senha'] = password_hash($data['data']['senha'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}
