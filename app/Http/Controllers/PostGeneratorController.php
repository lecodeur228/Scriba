<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RodiumAI\Facades\RodiumAI;
use Exception;

class PostGeneratorController extends Controller
{
    /**
     * Display the generator workspace.
     */
    public function index()
    {
        // Curated models for easy selection
        $models = [
            'openai/gpt-4o' => 'GPT-4o (Recommandé)',
            'openai/gpt-4o-mini' => 'GPT-4o Mini (Rapide)',
            'google/gemini-2.5-flash' => 'Gemini 2.5 Flash',
            'anthropic/claude-sonnet-4-6' => 'Claude 3.6 Sonnet',
            'deepseek/deepseek-v4-pro' => 'DeepSeek V4 Pro',
        ];

        return view('welcome', compact('models'));
    }

    /**
     * Call RodiumAI and return JSON response.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|min:5',
            'platform' => 'required|string|in:linkedin,tiktok',
            'tone' => 'required|string|in:professionnel,marketing,viral',
            'model' => 'nullable|string',
            'temperature' => 'nullable|numeric|between:0,2',
        ]);

        $subject = $request->input('subject');
        $platform = $request->input('platform');
        $tone = $request->input('tone');
        $model = $request->input('model', config('rodiumai.default_model', 'openai/gpt-4o'));
        $temperature = (float) $request->input('temperature', 0.7);

        // System prompt defining strict JSON response schema
        $systemPrompt = "Tu es un expert mondial en Growth Hacking et Copywriting spécialisé dans les réseaux sociaux (LinkedIn et TikTok). "
            . "Ton but est de générer du contenu hautement engageant et optimisé.\n\n"
            . "Tu dois obligatoirement retourner UNIQUEMENT un objet JSON valide (sans aucun enrobage Markdown comme ```json, sans texte avant ou après), "
            . "contenant exactement ces clés :\n"
            . "- 'post' : Le texte principal du post, rédigé en français. S'il s'agit de LinkedIn, structure-le avec une accroche percutante, des sauts de ligne réguliers pour une lecture fluide, des puces (bullet points) et une question/call-to-action à la fin. S'il s'agit de TikTok, fais une légende courte, rythmée, intrigante et dynamique. Utilise des émojis pertinents mais pas excessifs.\n"
            . "- 'hashtags' : Un tableau contenant 5 à 8 hashtags cibles et populaires pour la plateforme.\n"
            . "- 'short_variant' : Une version courte (moins de 280 caractères), percutante et optimisée pour un partage rapide.\n"
            . "- 'long_variant' : Une version longue et approfondie, structurée comme un mini-guide pédagogique avec des sections distinctes.";

        $userPrompt = "Génère un post sur le sujet suivant : \"{$subject}\"\n"
            . "Plateforme : {$platform}\n"
            . "Ton de communication : {$tone}";

        try {
            // Verify if default config API key is still the default stub
            $apiKey = config('rodiumai.api_key');
            if (empty($apiKey) || $apiKey === 'rd_sk_your_secret_key') {
                return response()->json([
                    'success' => false,
                    'message' => 'L\'API Key de RodiumAI semble invalide ou non configurée. Veuillez ajouter votre clé "RODIUMAI_API_KEY" dans le fichier .env.'
                ], 400);
            }

            // Build request
            $client = RodiumAI::systemPrompt($systemPrompt)
                ->temperature($temperature);

            if (!empty($model)) {
                $client = $client->model($model);
            }

            // Send call
            $response = $client->chat($userPrompt);
            $content = $response->content;

            // Strip Markdown formatting if the model wrapped it
            $cleanContent = trim($content);
            if (str_starts_with($cleanContent, '```')) {
                $cleanContent = preg_replace('/^```(?:json)?\s+|\s+```$/i', '', $cleanContent);
                $cleanContent = trim($cleanContent);
            }

            $data = json_decode($cleanContent, true);

            // Fallback: search for JSON using regex if json_decode failed
            if (json_last_error() !== JSON_ERROR_NONE) {
                if (preg_match('/\{.*\}/s', $cleanContent, $matches)) {
                    $data = json_decode($matches[0], true);
                }
            }

            // Fallback: parse raw output to fill out schema manually
            if (!$data || !is_array($data) || !isset($data['post'])) {
                preg_match_all('/#\w+/u', $content, $hashMatches);
                $hashtags = $hashMatches[0] ?? [];
                
                $data = [
                    'post' => $content,
                    'hashtags' => $hashtags,
                    'short_variant' => mb_substr($content, 0, 250) . '...',
                    'long_variant' => $content
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de communication avec RodiumAI : ' . $e->getMessage()
            ], 500);
        }
    }
}
