<?php
// Coded by Fikiri Mwasenga - MUST
require_once 'db_connect.php';

if (isset($_POST['query'])) {
    $user_query = trim($_POST['query']);
   
    if (empty($user_query)) {
        echo "Tafadhali andika swali halali.";
        exit;
    }

    // Kusafisha data ili kuzuia SQL Injection (Ulinzi wa Database)
    $clean_query = $conn->real_escape_string($user_query);

    // KANUNI (Rule-Based Matching): Tunatafuta neno kwenye safu ya keywords
    // Mfano: Mtumiaji akiandika "Nataka kujua kuhusu uhai", neno "uhai" litafanya matching
    $sql = "SELECT title, article_number, simplified_text, article_id
            FROM constitution_articles
            WHERE keywords LIKE '%$clean_query%'
            OR original_text LIKE '%$clean_query%'
            OR title LIKE '%$clean_query%'
            LIMIT 1";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Kama kifungu kimepatikana
        $row = $result->fetch_assoc();
       
        $response = "<b>" . $row['title'] . " (Ibara ya " . $row['article_number'] . "):</b><br>" . $row['simplified_text'];
       
        // REKODI LOGI (Onyesha uwezo wa kurekodi kwenye chatbot_logs kwa ajili ya System Testing)
        $article_id = $row['article_id'];
        // Kwa sasa tunatumia session ya mfano, unaweza kuiboresha baadae
        $session_id = "sess_must_demo";
       
        // Kupata rule_id inayohusika (kama ipo)
        $rule_sql = "SELECT rule_id FROM chatbot_rules WHERE article_id = $article_id LIMIT 1";
        $rule_result = $conn->query($rule_sql);
        $rule_id = ($rule_result->num_rows > 0) ? $rule_result->fetch_assoc()['rule_id'] : "NULL";

        // Kuingiza logi kwenye jedwali la chatbot_logs
        $log_sql = "INSERT INTO chatbot_logs (session_id, user_query, matched_rule_id, bot_response, accuracy_score)
                    VALUES ('$session_id', '$clean_query', $rule_id, '" . $conn->real_escape_string($response) . "', 1)";
        $conn->query($log_sql);

    } else {
        // Kama mfumo haujui neno hilo (Default Response)
        $response = "Samahani, sijaweza kupata kifungu sahihi cha Katiba kinachohusiana na swali lako. Jaribu kutumia maneno mepesi kama: <i>usawa, kuishi, sheria, au uhuru</i>.";
       
        // Rekodi logi ya kuwa mfumo umefeli (accuracy_score = 0) ili ikusaidie kwenye tathmini ya Chapter 4
        $session_id = "sess_must_demo";
        $log_sql = "INSERT INTO chatbot_logs (session_id, user_query, matched_rule_id, bot_response, accuracy_score)
                    VALUES ('$session_id', '$clean_query', NULL, '" . $conn->real_escape_string($response) . "', 0)";
        $conn->query($log_sql);
    }

    // Rudisha jibu kwenda kwenye skrini ya HTML
    echo $response;
}
?>