<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameContrasena extends Migration
{
    public function up()
    {
        // Rename column `contraseña` (with ñ) to `contrasena` (ASCII) if present.
        // Use raw SQL because some DB drivers / column names with special chars
        // can be tricky with Forge. This will fail if the source column doesn't exist.
        $this->db->query("ALTER TABLE `usuarios` CHANGE `contraseña` `contrasena` VARCHAR(255) NOT NULL;");
    }

    public function down()
    {
        // Revert the change (rename back)
        $this->db->query("ALTER TABLE `usuarios` CHANGE `contrasena` `contraseña` VARCHAR(255) NOT NULL;");
    }
}
