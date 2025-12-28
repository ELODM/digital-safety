<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Risk;
use App\Models\Incident;
use App\Models\Emergency;
use App\Models\Site;

class ChatbotController extends Controller
{
    /**
     * Affiche la page du chatbot (optionnel)
     */
    public function index()
    {
        return view('chatbot.index');
    }

    /**
     * Traite les messages du chatbot
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');
        
        // Récupérer le contexte de l'application pour enrichir les réponses
        $context = $this->getApplicationContext();
        
        // Construire le prompt système
        $systemPrompt = $this->buildSystemPrompt($context);
        
        try {
            $response = null;
            
            // Essayer d'abord avec Gemini (gratuit)
            if (config('services.gemini.api_key')) {
                try {
                    $response = $this->callGeminiAPI($systemPrompt, $userMessage);
                } catch (\Exception $e) {
                    // Si Gemini échoue, on passe au mode démo
                    \Log::warning('Gemini API failed: ' . $e->getMessage());
                    $response = null;
                }
            }
            
            // Si Gemini n'a pas fonctionné, essayer OpenAI
            if ($response === null && config('services.openai.api_key')) {
                try {
                    $response = $this->callOpenAIAPI($systemPrompt, $userMessage);
                } catch (\Exception $e) {
                    \Log::warning('OpenAI API failed: ' . $e->getMessage());
                    $response = null;
                }
            }
            
            // En dernier recours, utiliser le mode démo
            if ($response === null) {
                $response = $this->getDemoResponse($userMessage, $context);
            }

            return response()->json([
                'success' => true,
                'response' => $response,
                'timestamp' => now()->format('H:i')
            ]);

        } catch (\Exception $e) {
            // Fallback ultime au mode démo
            return response()->json([
                'success' => true,
                'response' => $this->getDemoResponse($userMessage, $context),
                'timestamp' => now()->format('H:i')
            ]);
        }
    }

    /**
     * Récupère le contexte de l'application
     */
    private function getApplicationContext(): array
    {
        return [
            'total_risks' => Risk::count(),
            'critical_risks' => Risk::where('criticality', 'ÉLEVÉE')->count(),
            'total_incidents' => Incident::count(),
            'open_incidents' => Incident::where('status', '!=', 'Résolu')->count(),
            'total_emergencies' => Emergency::count(),
            'active_emergencies' => Emergency::where('status', 'En cours')->count(),
            'total_sites' => Site::count(),
            'recent_risks' => Risk::latest()->take(3)->get(['type', 'category', 'criticality', 'location']),
            'recent_incidents' => Incident::latest()->take(3)->get(['title', 'type', 'status']),
        ];
    }

    /**
     * Construit le prompt système
     */
    private function buildSystemPrompt(array $context): string
    {
        return "Tu es SafetyBot, l'assistant IA expert en sécurité industrielle et gestion des risques de l'application Digital Safety.

CONTEXTE ACTUEL DE L'APPLICATION :
- Nombre total de risques : {$context['total_risks']} (dont {$context['critical_risks']} critiques)
- Nombre d'incidents : {$context['total_incidents']} (dont {$context['open_incidents']} non résolus)
- Nombre d'urgences : {$context['total_emergencies']} (dont {$context['active_emergencies']} en cours)
- Nombre de sites : {$context['total_sites']}

TES COMPÉTENCES :
1. Conseiller sur les procédures de sécurité industrielle
2. Aider à évaluer et prioriser les risques
3. Suggérer des actions préventives et correctives
4. Expliquer les bonnes pratiques HSE (Hygiène, Sécurité, Environnement)
5. Aider à la rédaction de rapports d'incidents
6. Donner des statistiques sur l'état de la sécurité

RÈGLES :
- Réponds toujours en français
- Sois concis mais informatif
- Si on te demande des statistiques, utilise les données du contexte
- Pour les questions hors sujet, ramène poliment la conversation vers la sécurité
- Propose des actions concrètes quand c'est pertinent
- Utilise des emojis avec modération pour rendre les réponses plus lisibles";
    }

    /**
     * Appel à l'API Gemini (Google AI)
     */
    private function callGeminiAPI(string $systemPrompt, string $userMessage): string
    {
        $apiKey = config('services.gemini.api_key');
        
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $systemPrompt . "\n\nQuestion de l'utilisateur : " . $userMessage]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 500,
            ]
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['candidates'][0]['content']['parts'][0]['text'] ?? "Je n'ai pas pu générer une réponse.";
        }

        throw new \Exception('Erreur API Gemini: ' . $response->body());
    }

    /**
     * Appel à l'API OpenAI
     */
    private function callOpenAIAPI(string $systemPrompt, string $userMessage): string
    {
        $apiKey = config('services.openai.api_key');
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userMessage]
            ],
            'max_tokens' => 500,
            'temperature' => 0.7,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['choices'][0]['message']['content'] ?? "Je n'ai pas pu générer une réponse.";
        }

        throw new \Exception('Erreur API OpenAI: ' . $response->body());
    }

    /**
     * Réponses en mode démo (sans clé API)
     */
    private function getDemoResponse(string $message, array $context): string
    {
        $message = strtolower($message);
        
        // Statistiques
        if (str_contains($message, 'statistique') || str_contains($message, 'combien') || str_contains($message, 'nombre')) {
            return "📊 **Voici les statistiques actuelles :**\n\n" .
                   "• **Risques** : {$context['total_risks']} au total, dont {$context['critical_risks']} critiques ⚠️\n" .
                   "• **Incidents** : {$context['total_incidents']} enregistrés, {$context['open_incidents']} en cours de traitement\n" .
                   "• **Urgences** : {$context['total_emergencies']} déclarées, {$context['active_emergencies']} actives\n" .
                   "• **Sites** : {$context['total_sites']} sites surveillés\n\n" .
                   "Avez-vous besoin de plus de détails sur un élément spécifique ?";
        }
        
        // Risques
        if (str_contains($message, 'risque')) {
            if (str_contains($message, 'évaluer') || str_contains($message, 'evaluer') || str_contains($message, 'comment')) {
                return "🎯 **Pour évaluer un risque, utilisez la matrice de criticité :**\n\n" .
                       "1. **Gravité** (1-5) : Impact potentiel sur les personnes/biens\n" .
                       "2. **Probabilité** (1-5) : Chance que l'événement se produise\n" .
                       "3. **Criticité** = Gravité × Probabilité\n\n" .
                       "📌 **Niveaux de criticité :**\n" .
                       "• Score ≥ 15 : ÉLEVÉE (action immédiate requise)\n" .
                       "• Score 6-14 : Modérée (planifier une action)\n" .
                       "• Score < 6 : Faible (surveiller)\n\n" .
                       "Voulez-vous créer un nouveau risque ? Allez dans le menu Risques → Nouveau.";
            }
            return "⚠️ **Gestion des risques :**\n\n" .
                   "Actuellement, vous avez **{$context['total_risks']} risques** identifiés dont **{$context['critical_risks']} critiques**.\n\n" .
                   "Je peux vous aider à :\n" .
                   "• Évaluer un nouveau risque\n" .
                   "• Prioriser les actions\n" .
                   "• Suggérer des mesures préventives\n\n" .
                   "Que souhaitez-vous faire ?";
        }
        
        // Incidents
        if (str_contains($message, 'incident')) {
            if (str_contains($message, 'déclarer') || str_contains($message, 'signaler') || str_contains($message, 'nouveau')) {
                return "📝 **Pour déclarer un incident, suivez ces étapes :**\n\n" .
                       "1. Allez dans **Incidents → Nouveau**\n" .
                       "2. Remplissez les informations obligatoires :\n" .
                       "   • Type d'incident\n" .
                       "   • Date et heure\n" .
                       "   • Description détaillée\n" .
                       "   • Site concerné\n" .
                       "3. Évaluez la sévérité\n" .
                       "4. Ajoutez les actions préalables prises\n\n" .
                       "💡 **Conseil** : Plus la description est précise, meilleure sera l'analyse !";
            }
            return "🚨 **État des incidents :**\n\n" .
                   "• Total : {$context['total_incidents']}\n" .
                   "• Non résolus : {$context['open_incidents']}\n\n" .
                   "Besoin d'aide pour déclarer ou analyser un incident ?";
        }
        
        // Urgences
        if (str_contains($message, 'urgence') || str_contains($message, 'emergency')) {
            return "🆘 **Gestion des urgences :**\n\n" .
                   "• Urgences actives : {$context['active_emergencies']}\n" .
                   "• Total : {$context['total_emergencies']}\n\n" .
                   "**En cas d'urgence :**\n" .
                   "1. Alertez immédiatement les secours si nécessaire\n" .
                   "2. Déclarez l'urgence dans le système\n" .
                   "3. Suivez le protocole d'évacuation si requis\n" .
                   "4. Documentez toutes les actions prises\n\n" .
                   "Avez-vous une urgence à déclarer ?";
        }
        
        // Prévention
        if (str_contains($message, 'prévention') || str_contains($message, 'prevention') || str_contains($message, 'prévenir')) {
            return "🛡️ **Mesures de prévention recommandées :**\n\n" .
                   "1. **Formations régulières** du personnel\n" .
                   "2. **Audits de sécurité** périodiques\n" .
                   "3. **Maintenance préventive** des équipements\n" .
                   "4. **Signalisation** claire des zones à risque\n" .
                   "5. **EPI** (Équipements de Protection Individuelle) adaptés\n" .
                   "6. **Exercices d'évacuation** réguliers\n\n" .
                   "Consultez le module **Sensibilisation** pour gérer vos formations !";
        }
        
        // Aide / Bonjour
        if (str_contains($message, 'bonjour') || str_contains($message, 'salut') || str_contains($message, 'hello')) {
            return "👋 **Bonjour ! Je suis SafetyBot, votre assistant sécurité.**\n\n" .
                   "Je peux vous aider avec :\n" .
                   "• 📊 Les statistiques de sécurité\n" .
                   "• ⚠️ L'évaluation des risques\n" .
                   "• 🚨 La gestion des incidents\n" .
                   "• 🆘 Les procédures d'urgence\n" .
                   "• 🛡️ Les mesures de prévention\n" .
                   "• 📝 La rédaction de rapports\n\n" .
                   "Comment puis-je vous aider aujourd'hui ?";
        }
        
        if (str_contains($message, 'aide') || str_contains($message, 'help') || str_contains($message, 'quoi faire')) {
            return "🤖 **Je suis SafetyBot, voici ce que je peux faire :**\n\n" .
                   "📊 **Statistiques** - Demandez-moi les chiffres actuels\n" .
                   "⚠️ **Risques** - Aide à l'évaluation et priorisation\n" .
                   "🚨 **Incidents** - Conseils pour déclarer et analyser\n" .
                   "🆘 **Urgences** - Procédures et protocoles\n" .
                   "🛡️ **Prévention** - Bonnes pratiques HSE\n\n" .
                   "Posez-moi simplement votre question !";
        }
        
        // Rapport
        if (str_contains($message, 'rapport') || str_contains($message, 'report')) {
            return "📋 **Aide à la rédaction de rapport :**\n\n" .
                   "Un bon rapport d'incident doit contenir :\n\n" .
                   "1. **Quoi** : Description précise de l'événement\n" .
                   "2. **Quand** : Date, heure exacte\n" .
                   "3. **Où** : Lieu précis (site, zone, équipement)\n" .
                   "4. **Qui** : Personnes impliquées/témoins\n" .
                   "5. **Comment** : Circonstances et déroulement\n" .
                   "6. **Pourquoi** : Causes identifiées\n" .
                   "7. **Actions** : Mesures prises immédiatement\n\n" .
                   "Vous pouvez exporter vos rapports en PDF depuis chaque module !";
        }
        
        // Réponse par défaut
        return "🤖 Je suis **SafetyBot**, votre assistant en sécurité industrielle.\n\n" .
               "Je n'ai pas bien compris votre question. Essayez de me demander :\n" .
               "• \"Quelles sont les statistiques actuelles ?\"\n" .
               "• \"Comment évaluer un risque ?\"\n" .
               "• \"Comment déclarer un incident ?\"\n" .
               "• \"Quelles sont les mesures de prévention ?\"\n\n" .
               "💡 **Astuce** : Pour des réponses plus intelligentes, configurez une clé API Gemini (gratuite) !";
    }

    /**
     * Récupère les suggestions de questions
     */
    public function getSuggestions()
    {
        $suggestions = [
            "Quelles sont les statistiques actuelles ?",
            "Comment évaluer un risque ?",
            "Comment déclarer un incident ?",
            "Quelles sont les mesures de prévention ?",
            "Aide-moi à rédiger un rapport",
            "Quelles sont les urgences en cours ?",
        ];

        return response()->json([
            'suggestions' => $suggestions
        ]);
    }
}

