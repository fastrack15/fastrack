<?php

function statusIcon($status)
{
    return $status
        ? '<span class="text-success fw-bold">✔</span>'
        : '<span class="text-danger fw-bold">✘</span>';
}
