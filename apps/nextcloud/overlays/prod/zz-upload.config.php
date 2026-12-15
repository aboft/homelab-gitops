<?php
// Keep resumable PUTs small enough for slow mobile connections.
$CONFIG = [
    'files.chunked_upload.max_size' => 10 * 1024 * 1024,
];
