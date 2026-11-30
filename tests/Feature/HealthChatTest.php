<?php

namespace Tests\Feature;

use App\Models\Account;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HealthChatTest extends TestCase
{
    private const ENDPOINT = 'https://generativelanguage.googleapis.com/v1beta/models/test-model:generateContent';

    private const BUSY_MESSAGE = 'Hệ thống đang bận, vui lòng thử lại sau.';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'test-model',
            'logging.channels.single.driver' => 'null',
        ]);

        Http::preventStrayRequests();
    }

    public function test_chat_is_rendered_on_storefront_pages_without_exposing_the_api_key(): void
    {
        $this->withoutVite();

        foreach (['/', '/gioi-thieu', '/san-pham'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('id="health-chat-panel"', false)
                ->assertSee('action="/chat/send"', false)
                ->assertSee('name="_token"', false)
                ->assertDontSee('test-gemini-key');
        }
    }

    public function test_it_sends_the_question_and_prompt_to_the_configured_model(): void
    {
        $reply = 'Đây là thông tin sức khỏe chung.';
        $question = str_repeat('á', 500);
        Http::fake([self::ENDPOINT => $this->geminiReply($reply)]);

        $this->postJson('/chat/send', ['message' => $question])->assertOk()->assertExactJson(['reply' => $reply]);

        Http::assertSent(fn (Request $request): bool => $request->url() === self::ENDPOINT
            && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
            && $request['system_instruction']['parts'][0]['text'] === config('services.gemini.system_prompt')
            && $request['contents'] === [['role' => 'user', 'parts' => [['text' => $question]]]]);
    }

    public function test_it_rejects_invalid_messages_before_contacting_gemini(): void
    {
        Http::fake();

        foreach ([null, '  ', ['câu hỏi'], str_repeat('á', 501)] as $message) {
            $this->postJson('/chat/send', ['message' => $message])->assertUnprocessable()
                ->assertExactJson(['message' => 'Vui lòng nhập câu hỏi có từ 1 đến 500 ký tự.']);
        }

        $this->postJson('/chat/send?message=question')->assertUnprocessable();
        Http::assertNothingSent();
    }

    public function test_it_requires_a_matching_csrf_token(): void
    {
        $this->app->instance('env', 'local');
        Http::fake([self::ENDPOINT => $this->geminiReply('Trả lời thử.')]);
        $question = ['message' => 'Câu hỏi thử.'];
        $this->withSession(['_token' => 'test-csrf-token']);

        $this->postJson('/chat/send', $question)->assertStatus(419);
        Http::assertNothingSent();

        $this->postJson('/chat/send', $question, ['X-CSRF-TOKEN' => 'test-csrf-token'])->assertOk();
    }

    public function test_it_limits_guests_by_ip_and_signed_in_customers_by_account(): void
    {
        Http::fake([self::ENDPOINT => $this->geminiReply('Trả lời thử.')]);
        $question = ['message' => 'Câu hỏi thử.'];
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1']);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/chat/send', $question)->assertOk();
        }

        $this->postJson('/chat/send', $question)->assertTooManyRequests()
            ->assertHeader('Retry-After')
            ->assertJsonPath('message', 'Bạn đã gửi 5 câu hỏi trong một phút. Vui lòng đợi một chút rồi thử lại.');

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.2'])->postJson('/chat/send', $question)->assertOk();
        $this->actingAs(Account::factory()->create());

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/chat/send', $question)->assertOk();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.3'])->postJson('/chat/send', $question)->assertTooManyRequests();
        Http::assertSentCount(11);
    }

    public function test_it_hides_gemini_errors_from_the_client(): void
    {
        Http::fake([self::ENDPOINT => Http::sequence()
            ->push(['error' => 'Private quota details'], 429)
            ->push(['error' => 'Private upstream details'], 500)
            ->push(['candidates' => []])]);

        foreach ([429, 502, 502] as $status) {
            $this->postJson('/chat/send', ['message' => 'Câu hỏi thử.'])->assertStatus($status)
                ->assertExactJson(['message' => self::BUSY_MESSAGE]);
        }
    }

    public function test_it_handles_missing_configuration_and_connection_failure(): void
    {
        Http::fake([self::ENDPOINT => Http::failedConnection('Private connection details')]);
        $question = ['message' => 'Câu hỏi thử.'];

        $this->postJson('/chat/send', $question)->assertStatus(504)
            ->assertExactJson(['message' => self::BUSY_MESSAGE]);

        config(['services.gemini.key' => '']);
        $this->postJson('/chat/send', $question)->assertStatus(503)
            ->assertExactJson(['message' => self::BUSY_MESSAGE]);
    }

    private function geminiReply(string $reply): array
    {
        return ['candidates' => [['content' => ['parts' => [['text' => $reply]]]]]];
    }
}
