<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mcp\ProductTools;
use App\Models\McpToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Server MCP (Model Context Protocol) lewat HTTP untuk mengelola produk dari
 * Claude. Tanpa sesi: setiap POST berisi satu pesan JSON-RPC (atau batch) dan
 * dijawab dengan JSON. Akses hanya dengan token admin (php artisan mcp:token).
 */
class McpController extends Controller
{
    private const PROTOCOL_VERSIONS = ['2025-06-18', '2025-03-26', '2024-11-05'];

    public function __construct(private ProductTools $tools)
    {
    }

    public function handle(Request $request): JsonResponse|Response
    {
        $token = McpToken::findValid($request->bearerToken());
        if (! $token) {
            return response()->json(['error' => 'Token MCP tidak valid'], 401)
                ->header('WWW-Authenticate', 'Bearer realm="mcp"');
        }
        $token->forceFill(['last_used_at' => now()])->saveQuietly();

        $payload = json_decode($request->getContent(), true);
        if (! is_array($payload)) {
            return response()->json($this->error(null, -32700, 'Parse error'), 400);
        }

        $isBatch = array_is_list($payload);
        $messages = $isBatch ? $payload : [$payload];
        $responses = [];

        foreach ($messages as $message) {
            $result = is_array($message) ? $this->dispatch($message, $token) : $this->error(null, -32600, 'Invalid Request');
            if ($result !== null) {
                $responses[] = $result;
            }
        }

        // Hanya notifikasi/respons: tidak ada yang perlu dijawab
        if (! $responses) {
            return response('', 202);
        }

        return response()->json($isBatch ? $responses : $responses[0]);
    }

    private function dispatch(array $message, McpToken $token): ?array
    {
        $id = $message['id'] ?? null;
        $method = $message['method'] ?? null;
        $params = is_array($message['params'] ?? null) ? $message['params'] : [];

        // Notifikasi (tanpa id) dan respons dari klien tidak dijawab
        if (! array_key_exists('id', $message)) {
            return null;
        }
        if (! is_string($method)) {
            return $this->error($id, -32600, 'Invalid Request');
        }

        return match ($method) {
            'initialize' => $this->result($id, [
                'protocolVersion' => in_array($params['protocolVersion'] ?? null, self::PROTOCOL_VERSIONS, true)
                    ? $params['protocolVersion']
                    : self::PROTOCOL_VERSIONS[0],
                'capabilities' => ['tools' => ['listChanged' => false]],
                'serverInfo' => ['name' => 'daeng-digital-printing-produk', 'title' => 'Daeng Digital Printing - Kelola Produk', 'version' => '1.0.0'],
                'instructions' => ProductTools::INSTRUCTIONS,
            ]),
            'ping' => $this->result($id, (object) []),
            'tools/list' => $this->result($id, ['tools' => $this->tools->definitions()]),
            'tools/call' => $this->callTool($id, $params, $token),
            default => $this->error($id, -32601, "Method not found: {$method}"),
        };
    }

    private function callTool(mixed $id, array $params, McpToken $token): array
    {
        $name = (string) ($params['name'] ?? '');
        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        if (! $this->tools->has($name)) {
            return $this->error($id, -32602, "Tool tidak dikenal: {$name}");
        }

        try {
            $data = $this->tools->call($name, $arguments);
            Log::info('MCP tool dipanggil', ['tool' => $name, 'user_id' => $token->user_id, 'token_id' => $token->id]);

            return $this->result($id, [
                'content' => [['type' => 'text', 'text' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]],
                'structuredContent' => $data,
                'isError' => false,
            ]);
        } catch (ValidationException $e) {
            return $this->toolError($id, 'Data tidak valid: ' . collect($e->errors())->flatten()->implode(' '));
        } catch (\DomainException $e) {
            return $this->toolError($id, $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('MCP tool gagal', ['tool' => $name, 'error' => $e->getMessage()]);

            return $this->toolError($id, 'Terjadi kesalahan di server. Coba lagi atau cek log.');
        }
    }

    private function toolError(mixed $id, string $message): array
    {
        return $this->result($id, ['content' => [['type' => 'text', 'text' => $message]], 'isError' => true]);
    }

    private function result(mixed $id, mixed $result): array
    {
        return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
    }

    private function error(mixed $id, int $code, string $message): array
    {
        return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]];
    }
}
