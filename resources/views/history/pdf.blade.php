<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport Mensuel - {{ $monthLabel }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h1 {
            color: #2563eb;
            text-align: center;
            margin-bottom: 30px;
        }
        h2 {
            color: #1e40af;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 5px;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #2563eb;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .total {
            font-weight: bold;
            background-color: #e5e7eb;
            padding: 10px;
            margin: 10px 0;
        }
        .summary {
            background-color: #eff6ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .summary-item {
            display: inline-block;
            width: 48%;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="color: #2563eb; margin: 0;">{{ $userName }}</h2>
        <p style="color: #6b7280; margin: 5px 0;">Entreprise</p>
    </div>
    <h1>📊 Rapport Mensuel - {{ $monthLabel }}</h1>
    
    <!-- Résumé -->
    <div class="summary">
        <h3>Résumé du Mois</h3>
        <div class="summary-item">
            <strong>Total Ventes:</strong> {{ number_format($totalVentes, 0, ',', ' ') }} FCFA
        </div>
        <div class="summary-item">
            <strong>Total Approvisionnements:</strong> {{ number_format($totalApprovisionnements, 0, ',', ' ') }} FCFA
        </div>
        <div class="summary-item">
            <strong>Nombre de Ventes:</strong> {{ $sales->count() }}
        </div>
        <div class="summary-item">
            <strong>Nombre d'Approvisionnements:</strong> {{ $supplies->count() }}
        </div>
        <div class="summary-item">
            <strong>Bénéfice Net:</strong> {{ number_format($totalVentes - $totalApprovisionnements, 0, ',', ' ') }} FCFA
        </div>
    </div>
    
    <!-- Ventes -->
    <h2>Ventes</h2>
    @if($sales->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->product->name ?? 'N/A' }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td>{{ number_format($sale->unit_price, 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($sale->total, 0, ',', ' ') }} FCFA</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="total">Total Ventes: {{ number_format($totalVentes, 0, ',', ' ') }} FCFA</div>
    @else
        <p>Aucune vente ce mois-ci.</p>
    @endif
    
    <!-- Approvisionnements -->
    <h2>Approvisionnements</h2>
    @if($supplies->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Coût Unitaire</th>
                    <th>Total</th>
                    <th>Fournisseur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($supplies as $supply)
                <tr>
                    <td>{{ $supply->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $supply->product->name ?? 'N/A' }}</td>
                    <td>{{ $supply->quantity }}</td>
                    <td>{{ number_format($supply->unit_cost, 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($supply->total, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $supply->supplier ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="total">Total Approvisionnements: {{ number_format($totalApprovisionnements, 0, ',', ' ') }} FCFA</div>
    @else
        <p>Aucun approvisionnement ce mois-ci.</p>
    @endif
    
    <!-- Mouvements -->
    <h2>Mouvements de Stock</h2>
    @if($movements->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Produit</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movements as $movement)
                <tr>
                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $movement->product->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($movement->type) }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>{{ $movement->note ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucun mouvement ce mois-ci.</p>
    @endif
    
    <div style="margin-top: 50px; text-align: center; color: #6b7280; font-size: 10px;">
        <p>Rapport généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>StockOS - Application de Gestion de Stock</p>
    </div>
</body>
</html>
