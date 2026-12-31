<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed\Api;

use Xmf\Api\ApiResponse;
use Xmf\Http\Message\HttpRequest;
use Xmf\Http\Message\HttpResponse;
use Xmf\Repository\EntityRepository;
use XoopsModules\Toolshed\Tool;

/** The Tool Shed for programs: the same rules as on the page, but the answers are JSON. */
final readonly class ToolApi
{
    /** @param EntityRepository $tools of the class Tool */
    public function __construct(private EntityRepository $tools, private int $memberId)
    {
    }

    public function answer(HttpRequest $request): HttpResponse
    {
        $hasId = isset($request->query['id']);

        $response = match (true) {
            $request->isMethod('GET') && !$hasId  => $this->all(),
            $request->isMethod('GET')             => $this->one($request),
            $request->isMethod('POST') && !$hasId => $this->offer($request),
            $request->isMethod('PUT') && $hasId   => $this->change($request),
            default                               => new ApiResponse(false, null, 'This is not possible here.', 405),
        };

        $answer = $response->toHttpResponse();

        // Who asks for something impossible learns what is possible.
        return $answer->status === 405 ? $answer->withHeader('Allow', $hasId ? 'GET, PUT' : 'GET, POST') : $answer;
    }

    private function all(): ApiResponse
    {
        $tools = $this->tools->findAll($this->tools->query()->orderBy('name')->limit(200));

        return new ApiResponse(true, array_map($this->present(...), $tools));
    }

    private function one(HttpRequest $request): ApiResponse
    {
        $tool = $this->find($request);

        return $tool === null ? $this->unknown() : new ApiResponse(true, $this->present($tool));
    }

    /** {"name": "Hedge trimmer"} */
    private function offer(HttpRequest $request): ApiResponse
    {
        $name = $request->body['name'] ?? null;
        if (!is_string($name)) {
            return new ApiResponse(false, null, 'Please send a "name".', 422);
        }

        $tool = new Tool($name, $this->memberId);
        $this->tools->save($tool);

        return new ApiResponse(true, $this->present($tool), null, 201);
    }

    /** {"mine": true} borrows the tool, {"mine": false} gives it back. Asking twice changes nothing. */
    private function change(HttpRequest $request): ApiResponse
    {
        $mine = $request->body['mine'] ?? null;
        if (!is_bool($mine)) {
            return new ApiResponse(false, null, 'Please send "mine" as true or false.', 422);
        }

        $tool = $this->find($request);
        if ($tool === null) {
            return $this->unknown();
        }
        if ($mine !== $this->isMine($tool)) {
            $mine ? $tool->lendTo($this->memberId, time()) : $tool->giveBack($this->memberId);
            $this->tools->saveIfUnchanged($tool);
        }

        return new ApiResponse(true, $this->present($tool));
    }

    private function isMine(Tool $tool): bool
    {
        return $this->memberId > 0 && $tool->borrowerId === $this->memberId;
    }

    private function find(HttpRequest $request): ?Tool
    {
        $id = filter_var($request->query['id'], FILTER_VALIDATE_INT);

        return $id === false ? null : $this->tools->find($id);
    }

    private function unknown(): ApiResponse
    {
        return new ApiResponse(false, null, _MD_TOOLSHED_UNKNOWN, 404);
    }

    /** What others may know about a tool. */
    private function present(Tool $tool): array
    {
        return [
            'id'    => $tool->id,
            'name'  => $tool->name,
            // XOOPS gives the name ready for HTML. JSON needs the plain text.
            'owner' => html_entity_decode(\XoopsUser::getUnameFromId($tool->ownerId), ENT_QUOTES, 'UTF-8'),
            'free'  => $tool->isFree(),
            'mine'  => $this->isMine($tool),
            'dueAt' => $tool->isFree() ? null : gmdate('Y-m-d\TH:i:s\Z', $tool->dueAt),
        ];
    }
}
