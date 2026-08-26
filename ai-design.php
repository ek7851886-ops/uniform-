<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$suggestion = null;
$error = null;

/**
 * Calls the Anthropic Claude API to generate a uniform design suggestion
 * based on what the customer describes.
 */
function getAiDesignSuggestion($businessName, $uniformType, $colors, $styleNotes) {
    $prompt = "You are a helpful uniform design consultant for a Pakistani tailoring business called "
        . "\"Anisha Uniform Center\". A customer has submitted this request:\n\n"
        . "Organization/School name: {$businessName}\n"
        . "Uniform type: {$uniformType}\n"
        . "Preferred colors: {$colors}\n"
        . "Style notes: {$styleNotes}\n\n"
        . "Suggest a clear, practical uniform design concept: fabric recommendation, color combination, "
        . "cut/style, and any embroidery/logo placement idea. Keep it to about 120-160 words, "
        . "friendly and easy for a non-technical customer to understand. Do not use markdown formatting.";

    $payload = json_encode([
        'model' => ANTHROPIC_MODEL,
        'max_tokens' => 400,
        'messages' => [
            ['role' => 'user', 'content' => $prompt]
        ],
    ]);

    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-api-key: ' . ANTHROPIC_API_KEY,
            'anthropic-version: 2023-06-01',
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return ['ok' => false, 'text' => null];
    }

    $data = json_decode($response, true);
    $text = $data['content'][0]['text'] ?? null;

    return ['ok' => $text !== null, 'text' => $text];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $businessName = trim($_POST['business_name'] ?? '');
    $uniformType = trim($_POST['uniform_type'] ?? '');
    $colors = trim($_POST['colors'] ?? '');
    $styleNotes = trim($_POST['style_notes'] ?? '');

    if ($businessName === '' || $uniformType === '') {
        $error = 'Please tell us the organization name and uniform type at least.';
    } elseif (ANTHROPIC_API_KEY === 'YOUR_ANTHROPIC_API_KEY_HERE') {
        $error = 'The AI Design Assistant is not fully set up yet — add your Anthropic API key in config/config.php.';
    } else {
        $result = getAiDesignSuggestion($businessName, $uniformType, $colors, $styleNotes);

        if ($result['ok']) {
            $suggestion = $result['text'];

            // Log the request + suggestion so admin can review it
            $stmt = $pdo->prepare('INSERT INTO ai_design_requests
                (user_id, school_or_business_name, uniform_type, preferred_colors, style_notes, ai_suggestion)
                VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $_SESSION['user_id'] ?? null,
                $businessName, $uniformType, $colors, $styleNotes, $suggestion,
            ]);
        } else {
            $error = 'Sorry, the AI Design Assistant could not generate a suggestion right now. Please try again in a moment.';
        }
    }
}

$pageTitle = 'AI Design Assistant';
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="text-center mb-4">
    <h2>✨ AI Uniform Design Assistant</h2>
    <p class="text-muted">Tell us about your school, team, or company — get an instant design idea before you order.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="ai-box p-4 mb-4">
        <?php if ($error): ?>
          <div class="alert alert-warning"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" id="aiDesignForm">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">School / Business Name</label>
              <input type="text" name="business_name" class="form-control" value="<?= e($_POST['business_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Uniform Type</label>
              <select name="uniform_type" class="form-select" required>
                <option value="">Select...</option>
                <option>School Uniform</option>
                <option>College Uniform</option>
                <option>Office Uniform</option>
                <option>Sports Kit</option>
                <option>Security/Staff Uniform</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Preferred Colors</label>
            <input type="text" name="colors" class="form-control" placeholder="e.g. navy blue and white" value="<?= e($_POST['colors'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Style Notes</label>
            <textarea name="style_notes" class="form-control" rows="3" placeholder="Logo placement, formal/casual, any special requirement..."><?= e($_POST['style_notes'] ?? '') ?></textarea>
          </div>
          <button type="submit" id="aiSubmitBtn" class="btn btn-warning w-100">Get Design Idea</button>
        </form>
      </div>

      <?php if ($suggestion): ?>
        <div class="card p-4 border-warning">
          <h5>💡 Suggested Design</h5>
          <p class="mb-3"><?= nl2br(e($suggestion)) ?></p>
          <a href="catalog.php" class="btn btn-outline-primary btn-sm">Browse Matching Uniforms in Catalog</a>
          <p class="small text-muted mt-2 mb-0">Like this idea? Contact us on WhatsApp or place a custom order note when checking out a similar product.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
