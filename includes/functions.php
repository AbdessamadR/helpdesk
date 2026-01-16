<?php

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Vérifie si l'utilisateur peut accéder au ticket
 */
function ownerCheck(array $ticket): void {
    if (
        $ticket['owner_id'] != $_SESSION['user_id']
        && $_SESSION['role'] !== 'ROLE_ADMIN'
    ) {
        http_response_code(403);
        exit('403 Forbidden');
    }
}

/**
 * Interdit action si ticket CLOSED
 */
function blockIfClosed(string $status): void {
    if ($status === 'CLOSED') {
        die('Ticket clôturé : action interdite');
    }
}
