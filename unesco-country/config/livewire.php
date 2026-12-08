<?php

return [
    // Match the editor's per-file video limit; image fields apply their own smaller limits.
    'temporary_file_upload' => [
        'rules' => ['required', 'file', 'max:51200'],
    ],
];
