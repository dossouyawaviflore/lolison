@component('mail::message')
# Votre commande est en cours de traitement

Bonjour **{{ $order->customer_name }}**,

Nous vous confirmons que votre commande **{{ $order->order_number }}** passée le **{{ $order->created_at->format('d/m/Y H:i') }}** est actuellement **en cours de traitement** par notre équipe.

## Récapitulatif de votre commande

| Produit | Quantité | Prix unitaire | Total |
| :------- | :--------: | ------------: | ----: |
@foreach($order->items as $item)
| {{ $item->product?->name ?? 'Produit' }} | {{ $item->quantity }} | {{ number_format($item->price, 0, ',', ' ') }} FCFA | {{ number_format($item->total, 0, ',', ' ') }} FCFA |
@endforeach

**Sous-total :** {{ number_format($order->subtotal, 0, ',', ' ') }} FCFA  
**Livraison :** {{ number_format($order->shipping, 0, ',', ' ') }} FCFA  
**Total :** {{ number_format($order->total, 0, ',', ' ') }} FCFA

**Statut actuel :** En cours de traitement

**Méthode de paiement :** {{ $order->payment ? __('payment.' . $order->payment->method) : 'Non renseignée' }}

@if($order->customer_email)
@component('mail::button', ['url' => route('orders.track', $order->order_number)])
Suivre ma commande
@endcomponent
@endif

Si vous avez des questions, n'hésitez pas à nous contacter.

Cordialement,  
**L'équipe LOLI'SON GLOBAL**  
{{ config('mail.from.address') }}
@endcomponent
