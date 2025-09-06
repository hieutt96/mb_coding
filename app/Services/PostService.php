<?php 

namespace App\Services;
use App\Exceptions\AppException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;
use App\Constants\ConstantUtil;
use Illuminate\Support\Facades\Redis;
use App\Models\Post;
use App\Models\User;
use GuzzleHttp\Client;
use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory;

class PostService{

	public static $instance;

	public static function getInstance(){

		if(self::$instance == null){

			self::$instance = new PostService();
		}
		return self::$instance;
	}

    public function getSummaryFile($file){

        $text = '';
        $ext = $file->getClientOriginalExtension();
        // Lấy text từ file
        if ($ext === 'txt') {
            $text = file_get_contents($file->getPathname());
        } elseif ($ext == 'pdf') {
            $parser = new Parser();
            $pdf = $parser->parseFile($file->getPathname());
            $text = $pdf->getText();
        } elseif (in_array($ext, ['doc', 'docx'])) {
            $text = $this->readWordFile($file->getPathname());
        }else{
            return '';
        }
        // Giới hạn nội dung gửi sang OpenAI (tránh quá to)
        $text = mb_substr($text, 0, 40000);
        // Gọi OpenAI API bằng Guzzle
        $client = new Client();
        $response = $client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type'  => 'application/json',
            ],
            'json' => [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'Bạn là trợ lý AI chuyên tóm tắt tài liệu.'],
                    ['role' => 'user', 'content' => "Hãy tóm tắt nội dung sau:\n\n" . $text],
                ],
            ],
        ]);
        $result = json_decode($response->getBody(), true);
        $summary = $result['choices'][0]['message']['content'];
        return $summary ? preg_replace('/^Nội dung sách[:：]?\s*/ui', '', $summary) : '';
    }

	private function readWordFile(string $path): string
    {
        $phpWord = IOFactory::load($path);
        $text = '';
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getText')) {
                    $text .= $element->getText() . " ";
                }
            }
        }
        return $text;
    }
}