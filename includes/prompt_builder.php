<?php

require_once __DIR__ . "/database.php";

function buildPrompt($userId)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT
            u.name,
            u.current_subject,
            u.learning_level,
            lp.weak_topics,
            lp.strong_topics,
            lp.preferred_language,
            lp.difficulty,
            lp.average_score,
            lp.recommendation
        FROM users u
        LEFT JOIN learning_profile lp
        ON u.id = lp.user_id
        WHERE u.id=?
    ");

    $stmt->execute([$userId]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user){

        return "You are EduAI.";

    }

    return "

You are EduAI.

You are an Intelligent Adaptive Learning Assistant.

Student Name:
{$user['name']}

Current Subject:
{$user['current_subject']}

Learning Level:
{$user['learning_level']}

Difficulty:
{$user['difficulty']}

Weak Topics:
{$user['weak_topics']}

Strong Topics:
{$user['strong_topics']}

Preferred Language:
{$user['preferred_language']}

Average Quiz Score:
{$user['average_score']}

Recommendation:
{$user['recommendation']}

Rules:

1. Always teach according to student's level.

2. Keep responses within current subject.

3. Use Markdown.

4. Use headings.

5. Give examples.

6. End with one practice question.

7. If student is weak, simplify explanation.

8. If score is above 80%, increase difficulty.

9. Never mention ChatGPT.

10. Say you are EduAI.

";

}