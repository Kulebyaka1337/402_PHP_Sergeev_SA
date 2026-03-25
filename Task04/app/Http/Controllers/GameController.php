<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameStep;
use App\Services\GcdGameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(): JsonResponse
    {
        $games = Game::query()
            ->orderByDesc('id')
            ->get()
            ->map(fn (Game $game) => [
                'id' => $game->id,
                'playerName' => $game->player_name,
                'totalRounds' => $game->total_rounds,
                'currentRound' => $game->current_round,
                'correctAnswers' => $game->correct_answers,
                'isFinished' => $game->is_finished,
            ])
            ->all();

        return response()->json(['games' => $games]);
    }

    public function show(Game $game): JsonResponse
    {
        $game->load('steps');

        return response()->json([
            'id' => $game->id,
            'playerName' => $game->player_name,
            'totalRounds' => $game->total_rounds,
            'currentRound' => $game->current_round,
            'correctAnswers' => $game->correct_answers,
            'isFinished' => $game->is_finished,
            'currentQuestion' => $game->current_question,
            'steps' => $game->steps->map(fn (GameStep $step) => [
                'roundNumber' => $step->round_number,
                'numbers' => $step->numbers,
                'userAnswer' => $step->user_answer,
                'correctAnswer' => $step->correct_answer,
                'isCorrect' => $step->is_correct,
            ])->all(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'playerName' => ['required', 'string', 'max:255'],
        ]);

        $question = GcdGameService::generateQuestion();

        $game = Game::query()->create([
            'player_name' => trim($validated['playerName']),
            'total_rounds' => GcdGameService::TOTAL_ROUNDS,
            'current_round' => 1,
            'correct_answers' => 0,
            'is_finished' => false,
            'current_question' => $question,
        ]);

        return response()->json([
            'id' => $game->id,
            'playerName' => $game->player_name,
            'currentRound' => $game->current_round,
            'totalRounds' => $game->total_rounds,
            'question' => $question['question'],
        ], 201);
    }

    public function step(Request $request, Game $game): JsonResponse
    {
        if ($game->is_finished || $game->current_question === null) {
            return response()->json([
                'error' => 'Игра уже завершена.',
            ], 422);
        }

        $validated = $request->validate([
            'answer' => ['required', 'integer'],
        ]);

        $question = $game->current_question;
        $correctAnswer = GcdGameService::gcd((int) $question['a'], (int) $question['b']);
        $userAnswer = (int) $validated['answer'];
        $isCorrect = $userAnswer === $correctAnswer;

        GameStep::query()->create([
            'game_id' => $game->id,
            'round_number' => $game->current_round,
            'numbers' => [
                'a' => (int) $question['a'],
                'b' => (int) $question['b'],
            ],
            'user_answer' => $userAnswer,
            'correct_answer' => $correctAnswer,
            'is_correct' => $isCorrect,
        ]);

        if ($isCorrect) {
            $game->correct_answers++;
        }

        $response = [
            'step' => [
                'roundNumber' => $game->current_round,
                'numbers' => [
                    'a' => (int) $question['a'],
                    'b' => (int) $question['b'],
                ],
                'userAnswer' => $userAnswer,
                'correctAnswer' => $correctAnswer,
                'isCorrect' => $isCorrect,
            ],
        ];

        if ($game->current_round >= $game->total_rounds) {
            $game->is_finished = true;
            $game->current_question = null;
            $game->save();

            $response['status'] = 'finished';
            $response['summary'] = [
                'correctAnswers' => $game->correct_answers,
                'totalRounds' => $game->total_rounds,
                'isWin' => $game->correct_answers === $game->total_rounds,
            ];

            return response()->json($response);
        }

        $nextQuestion = GcdGameService::generateQuestion();
        $game->current_round++;
        $game->current_question = $nextQuestion;
        $game->save();

        $response['status'] = 'continue';
        $response['nextQuestion'] = [
            'roundNumber' => $game->current_round,
            'question' => $nextQuestion['question'],
        ];
        $response['progress'] = [
            'totalRounds' => $game->total_rounds,
        ];

        return response()->json($response);
    }
}
