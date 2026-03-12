<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Devis PC - TechMatch</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            background: #fff;
            line-height: 1.5;
        }

        .container {
            padding: 30px;
        }

        /* Header */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 3px solid #6366F1;
            padding-bottom: 20px;
        }

        .header-left {
            display: table-cell;
            width: 50%;
            vertical-align: middle;
        }

        .header-right {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: middle;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #6366F1;
        }

        .logo span {
            color: #10B981;
        }

        .tagline {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }

        .document-title {
            font-size: 24px;
            font-weight: bold;
            color: #1a1a2e;
        }

        .document-info {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }

        /* Info boxes */
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }

        .info-box {
            display: table-cell;
            width: 48%;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            vertical-align: top;
        }

        .info-box:first-child {
            margin-right: 4%;
        }

        .info-box-title {
            font-size: 10px;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .info-box-content {
            font-size: 12px;
            color: #333;
        }

        /* Components table */
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }

        .components-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .components-table th {
            background: #6366F1;
            color: white;
            padding: 12px 10px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .components-table th:first-child {
            border-radius: 6px 0 0 0;
        }

        .components-table th:last-child {
            border-radius: 0 6px 0 0;
            text-align: right;
        }

        .components-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }

        .components-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .components-table tr:last-child td:first-child {
            border-radius: 0 0 0 6px;
        }

        .components-table tr:last-child td:last-child {
            border-radius: 0 0 6px 0;
        }

        .component-type {
            font-size: 10px;
            color: #6366F1;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .component-name {
            font-weight: bold;
            color: #1a1a2e;
        }

        .component-brand {
            font-size: 10px;
            color: #666;
        }

        .component-specs {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }

        .component-price {
            text-align: right;
            font-weight: bold;
            color: #1a1a2e;
            white-space: nowrap;
        }

        /* Total section */
        .total-section {
            margin-top: 20px;
            border-top: 2px solid #e5e7eb;
            padding-top: 15px;
        }

        .total-row {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .total-label {
            display: table-cell;
            width: 80%;
            text-align: right;
            padding-right: 20px;
            color: #666;
        }

        .total-value {
            display: table-cell;
            width: 20%;
            text-align: right;
            font-weight: bold;
        }

        .grand-total {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .grand-total .total-label {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
        }

        .grand-total .total-value {
            font-size: 22px;
            color: white;
        }

        /* Performance section */
        .performance-section {
            margin-top: 30px;
            background: #f0f9ff;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #6366F1;
        }

        .performance-title {
            font-size: 14px;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 10px;
        }

        .performance-bar-container {
            background: #e5e7eb;
            height: 20px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .performance-bar {
            height: 20px;
            border-radius: 10px;
            background-color: #6366F1;
}

        .performance-text {
            font-size: 11px;
            color: #666;
        }

        /* Notes section */
        .notes-section {
            margin-top: 30px;
            padding: 15px;
            background: #fffbeb;
            border-radius: 8px;
            border-left: 4px solid #F59E0B;
        }

        .notes-title {
            font-size: 12px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 8px;
        }

        .notes-content {
            font-size: 10px;
            color: #78350f;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .footer-brand {
            font-weight: bold;
            color: #6366F1;
        }

        /* Compatibility section */
        .compatibility-section {
            margin-top: 25px;
            padding: 15px;
            background: #f0fdf4;
            border-radius: 8px;
            border-left: 4px solid #10B981;
        }

        .compatibility-title {
            font-size: 12px;
            font-weight: bold;
            color: #166534;
            margin-bottom: 8px;
        }

        .compatibility-item {
            font-size: 10px;
            color: #15803d;
            margin-bottom: 4px;
        }

        .compatibility-icon {
            color: #10B981;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <div class="logo">Tech<span>Match</span></div>
                <div class="tagline">Configurateur PC Expert</div>
            </div>
            <div class="header-right">
                <div class="document-title">DEVIS</div>
                <div class="document-info">
                    N° {{ $devisNumber }}<br>
                    Date : {{ $date }}
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div class="info-box">
                <div class="info-box-title">Configuration</div>
                <div class="info-box-content">
                    <strong>{{ $configName }}</strong><br>
                    {{ $componentCount }} composants sélectionnés<br>
                    Créé le {{ $date }}
                </div>
            </div>
            <div class="info-box" style="margin-left: 4%;">
                <div class="info-box-title">Validité</div>
                <div class="info-box-content">
                    Ce devis est valable 30 jours<br>
                    à compter de la date d'émission.<br>
                    Prix TTC, TVA incluse (20%)
                </div>
            </div>
        </div>

        <!-- Components Table -->
        <div class="section-title">Détail des composants</div>
        <table class="components-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Type</th>
                    <th style="width: 55%;">Composant</th>
                    <th style="width: 15%;">Performance</th>
                    <th style="width: 15%;">Prix</th>
                </tr>
            </thead>
            <tbody>
                @foreach($components as $component)
                <tr>
                    <td>
                        <div class="component-type">{{ $component['type_label'] }}</div>
                    </td>
                    <td>
                        <div class="component-name">{{ $component['name'] }}</div>
                        <div class="component-brand">{{ $component['brand'] }}</div>
                        @if(!empty($component['specs_summary']))
                        <div class="component-specs">{{ $component['specs_summary'] }}</div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: bold; color: {{ $component['performance_color'] }};">
                            {{ $component['performance_score'] }}/100
                        </div>
                    </td>
                    <td class="component-price">
                        {{ number_format($component['price'], 2, ',', ' ') }} €
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total Section -->
        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Sous-total HT :</div>
                <div class="total-value">{{ number_format($subtotalHT, 2, ',', ' ') }} €</div>
            </div>
            <div class="total-row">
                <div class="total-label">TVA (20%) :</div>
                <div class="total-value">{{ number_format($tva, 2, ',', ' ') }} €</div>
            </div>
            <div class="grand-total">
                <div class="total-row" style="margin-bottom: 0;">
                    <div class="total-label">TOTAL TTC :</div>
                    <div class="total-value">{{ number_format($total, 2, ',', ' ') }} €</div>
                </div>
            </div>
        </div>

        <!-- Performance Section -->
        <div class="performance-section">
            <div class="performance-title">🎮 Score de Performance Global</div>
           <div class="performance-bar-container">
    @php
        $barWidth = max(0, min(100, $averagePerformance));
    @endphp
    <div class="performance-bar" style="width: {{ $barWidth }}%;"></div>
</div>
            <div class="performance-text">
                Score moyen : <strong>{{ $averagePerformance }}/100</strong> — 
                @if($averagePerformance >= 90)
                    Configuration Ultra Haut de Gamme — Idéale pour le gaming 4K, création de contenu et workstation professionnelle.
                @elseif($averagePerformance >= 75)
                    Configuration Haut de Gamme — Excellente pour le gaming 1440p et la productivité exigeante.
                @elseif($averagePerformance >= 60)
                    Configuration Milieu de Gamme — Parfaite pour le gaming 1080p et les tâches quotidiennes.
                @else
                    Configuration Entrée de Gamme — Adaptée pour le gaming léger et la bureautique.
                @endif
            </div>
        </div>

        <!-- Compatibility Section -->
        <div class="compatibility-section">
            <div class="compatibility-title">✓ Compatibilité vérifiée</div>
            @foreach($compatibilityChecks as $check)
            <div class="compatibility-item">
                <span class="compatibility-icon">✓</span> {{ $check }}
            </div>
            @endforeach
        </div>

        <!-- Notes Section -->
        <div class="notes-section">
            <div class="notes-title">📋 Informations importantes</div>
            <div class="notes-content">
                • Les prix sont indicatifs et peuvent varier selon les revendeurs.<br>
                • La disponibilité des produits n'est pas garantie.<br>
                • L'assemblage et l'installation ne sont pas inclus dans ce devis.<br>
                • Nous recommandons de vérifier la compatibilité finale avant l'achat.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            Devis généré par <span class="footer-brand">TechMatch</span> — Configurateur PC Expert<br>
            {{ $date }} • Ce document est fourni à titre informatif uniquement.
        </div>
    </div>
</body>
</html>
