<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'currency' => 'nullable|string|max:10',
            'shop_description' => 'nullable|string|max:1000',
            'timezone' => 'nullable|string|max:100',
        ]);

        $this->saveSettings($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Paramètres généraux mis à jour avec succès !');
    }

    public function updatePayment(Request $request)
    {
        $validated = $request->validate([
            'payment_methods' => 'nullable|array',
            'payment_methods.*' => 'string|in:cash,card,mobile_money,bank_transfer',
            'stripe_key' => 'nullable|string|max:255',
            'stripe_secret' => 'nullable|string|max:255',
            'paypal_client_id' => 'nullable|string|max:255',
            'paypal_secret' => 'nullable|string|max:255',
        ]);

        $this->saveSettings($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Paramètres de paiement mis à jour avec succès !');
    }

    public function updateShipping(Request $request)
    {
        $validated = $request->validate([
            'shipping_methods' => 'nullable|array',
            'shipping_methods.*' => 'string|in:standard,express,same_day',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'shipping_cost' => 'nullable|numeric|min:0',
            'delivery_days' => 'nullable|integer|min:0',
            'shipping_zones' => 'nullable|array',
        ]);

        $this->saveSettings($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Paramètres de livraison mis à jour avec succès !');
    }

    public function updateNotifications(Request $request)
    {
        $validated = $request->validate([
            'order_confirmation' => 'nullable|boolean',
            'order_status_update' => 'nullable|boolean',
            'new_order_notification' => 'nullable|boolean',
            'stock_alert' => 'nullable|boolean',
            'promotional_emails' => 'nullable|boolean',
            'email_notifications' => 'nullable|boolean',
            'sms_notifications' => 'nullable|boolean',
        ]);

        $this->saveSettings($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Paramètres de notifications mis à jour avec succès !');
    }

    // Afficher la page de configuration du paiement
    public function payment()
    {
        $settings = $this->getSettings();
        return view('admin.settings.payment', compact('settings'));
    }

    // Afficher la page de configuration de la livraison
    public function shipping()
    {
        $settings = $this->getSettings();
        return view('admin.settings.shipping', compact('settings'));
    }

    private function getSettings()
    {
        // Récupérer les paramètres depuis la base de données
        $settings = Setting::where('key', '=', 'app_settings')->first();

        if ($settings) {
            return $settings->value;
        }

        // Valeurs par défaut
        return $this->getDefaultSettings();
    }

    private function getDefaultSettings()
    {
        return [
            // Général
            'shop_name' => 'Platô.io',
            'contact_email' => 'contact@platao.io',
            'phone' => '+225 07 08 09 10 11',
            'currency' => 'XOF',
            'shop_description' => 'Plateforme de vente de matériels informatiques et technologiques',
            'timezone' => 'Africa/Abidjan',

            // Paiement
            'payment_methods' => ['cash', 'card', 'mobile_money', 'bank_transfer'],
            'stripe_key' => env('STRIPE_KEY', ''),
            'stripe_secret' => env('STRIPE_SECRET', ''),
            'paypal_client_id' => env('PAYPAL_CLIENT_ID', ''),
            'paypal_secret' => env('PAYPAL_SECRET', ''),

            // Livraison
            'shipping_methods' => ['standard', 'express'],
            'free_shipping_threshold' => 100000,
            'shipping_cost' => 5000,
            'delivery_days' => 3,
            'shipping_zones' => [
                'Abidjan' => ['cost' => 3000, 'days' => 1],
                'Autres villes' => ['cost' => 5000, 'days' => 3],
            ],

            // Notifications
            'order_confirmation' => true,
            'order_status_update' => true,
            'new_order_notification' => true,
            'stock_alert' => true,
            'promotional_emails' => false,
            'email_notifications' => true,
            'sms_notifications' => false,
        ];
    }

    private function saveSettings($settings)
    {
        // Récupérer les paramètres actuels
        $current = $this->getSettings();

        // Fusionner avec les nouvelles valeurs
        $merged = array_merge($current, $settings);

        // Sauvegarder dans la base de données
        Setting::updateOrCreate(
            ['key' => 'app_settings'],
            ['value' => $merged]
        );
    }
}
