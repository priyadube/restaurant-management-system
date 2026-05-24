<?php
require_once __DIR__ . '/db/db.php';

if ($conn) {
    echo "✅ DB Connected Successfully";
} else {
    echo "❌ DB Failed";
}
?>