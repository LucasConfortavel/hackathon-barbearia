<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../middleware/Auth.php';

header('Content-Type: application/pdf');

$auth = Auth::authenticate();
if (!$auth['success'] || $auth['user']['role'] !== 'admin') {
    http_response_code(403);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);
$appointments = $input['appointments'] ?? [];

// Simple PDF generation (in production, use a library like TCPDF or FPDF)
$pdf_content = "RELATÓRIO DE AGENDAMENTOS\n\n";
$pdf_content .= "Data de Geração: " . date('d/m/Y H:i:s') . "\n\n";
$pdf_content .= str_repeat("=", 80) . "\n\n";

foreach ($appointments as $apt) {
    $pdf_content .= "Cliente: " . $apt['client_name'] . "\n";
    $pdf_content .= "Barbeiro: " . $apt['barber_name'] . "\n";
    $pdf_content .= "Serviço: " . $apt['service_name'] . "\n";
    $pdf_content .= "Data: " . date('d/m/Y', strtotime($apt['appointment_date'])) . "\n";
    $pdf_content .= "Horário: " . $apt['appointment_time'] . "\n";
    $pdf_content .= "Valor: R$ " . number_format($apt['price'], 2, ',', '.') . "\n";
    $pdf_content .= "Status: " . $apt['status'] . "\n";
    $pdf_content .= str_repeat("-", 80) . "\n\n";
}

$pdf_content .= "\nTotal de Agendamentos: " . count($appointments) . "\n";
$total = array_sum(array_column($appointments, 'price'));
$pdf_content .= "Valor Total: R$ " . number_format($total, 2, ',', '.') . "\n";

header('Content-Disposition: attachment; filename="agendamentos-' . date('Y-m-d') . '.txt"');
echo $pdf_content;
