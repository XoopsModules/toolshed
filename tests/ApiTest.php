<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Xmf\Http\Message\HttpRequest;
use Xmf\Http\Message\HttpResponse;
use Xmf\Http\Middleware\Pipeline;
use Xmf\Repository\EntityRepository;
use Xmf\Repository\OptimisticLockException;
use XoopsModules\Toolshed\Api\JsonOnly;
use XoopsModules\Toolshed\Api\MembersOnly;
use XoopsModules\Toolshed\Api\RefusalToResponse;
use XoopsModules\Toolshed\Api\ToolApi;
use XoopsModules\Toolshed\LoanRefused;
use XoopsModules\Toolshed\Refusal;

require_once dirname(__DIR__) . '/language/english/main.php';

final class ApiTest extends TestCase
{
    private const array JSON = ['content-type' => 'application/json; charset=utf-8'];

    public function testAGuestMayLookButNotChange(): void
    {
        self::assertSame(204, $this->send(0, new HttpRequest('GET', '/api.php')));
        self::assertSame(401, $this->send(0, new HttpRequest('PUT', '/api.php', headers: self::JSON)));
    }

    public function testAFormOfAnotherWebsiteIsRefused(): void
    {
        $form = ['content-type' => 'application/x-www-form-urlencoded'];

        self::assertSame(415, $this->send(2, new HttpRequest('POST', '/api.php', headers: $form)));
        self::assertSame(204, $this->send(2, new HttpRequest('POST', '/api.php', headers: self::JSON)));
    }

    public function testTheShedSaysWhy(): void
    {
        $lent   = static fn(): HttpResponse => throw new LoanRefused(Refusal::Lent);
        $answer = new RefusalToResponse()->process(new HttpRequest('PUT', '/api.php'), $lent);

        self::assertSame(409, $answer->status);
        self::assertIsArray($answer->body);
        self::assertSame('LENT', $answer->body['data']['reason']);
    }

    public function testSomebodyWasFaster(): void
    {
        $changed = static fn(): HttpResponse => throw new OptimisticLockException('Tool', '1');
        $answer  = new RefusalToResponse()->process(new HttpRequest('PUT', '/api.php'), $changed);

        self::assertSame(409, $answer->status);
        self::assertIsArray($answer->body);
        self::assertSame('CHANGED', $answer->body['data']['reason']);
    }

    public function testTheApiSaysWhatIsMissing(): void
    {
        self::assertSame(422, $this->ask(new HttpRequest('POST', '/api.php', body: []))->status);
        self::assertSame(422, $this->ask(new HttpRequest('PUT', '/api.php', ['id' => '1'], body: ['mine' => 'yes']))->status);
        self::assertSame(404, $this->ask(new HttpRequest('GET', '/api.php', ['id' => '99']))->status);
        self::assertSame(404, $this->ask(new HttpRequest('GET', '/api.php', ['id' => 'ladder']))->status);
    }

    public function testTheApiSaysWhatIsPossible(): void
    {
        $answer = $this->ask(new HttpRequest('DELETE', '/api.php', ['id' => '1']));

        self::assertSame(405, $answer->status);
        self::assertSame('GET, PUT', $answer->headers['Allow'] ?? null);
    }

    /** Asks the real API of a shed without tools. */
    private function ask(HttpRequest $request): HttpResponse
    {
        return new ToolApi(self::createStub(EntityRepository::class), 2)->answer($request);
    }

    /** 204 is the answer of the shed: the request got through. */
    private function send(int $memberId, HttpRequest $request): int
    {
        $pipeline = new Pipeline([new MembersOnly($memberId), new JsonOnly()]);

        return $pipeline->handle($request, static fn(): HttpResponse => HttpResponse::noContent())->status;
    }
}
