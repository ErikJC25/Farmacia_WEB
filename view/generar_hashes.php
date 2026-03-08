<?php
echo "--- Hashes para Usuarios ---\n";
echo "admin_root (Admin123!): " . password_hash("Admin123!", PASSWORD_DEFAULT) . "\n";

echo "--- Hashes para Clientes ---\n";
echo "sofia.morales@example.com (sofia123): " . password_hash("sofia123", PASSWORD_DEFAULT) . "\n";
?>