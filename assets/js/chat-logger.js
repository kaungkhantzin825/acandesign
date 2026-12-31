/* Saves each chatbot question + answer to /chat-log.php for the admin panel.
   It only listens to a copy of the widget's own requests, so embed.js stays
   unmodified and a logging failure can never break the chat.
   Must load after ACanChatConfig is set and before embed.js. */
(function () {
  "use strict";

  var config = window.ACanChatConfig;
  if (!config || !config.apiBase || !window.fetch || !window.TextDecoder || !window.crypto) return;

  var LOG_URL = "/chat-log.php";
  var chatUrl = config.apiBase.replace(/\/+$/, "") + "/api/chat";
  var originalFetch = window.fetch;
  var active = [];

  function newId() {
    var bytes = window.crypto.getRandomValues(new Uint8Array(16));
    return Array.prototype.map.call(bytes, function (b) { return ("0" + b.toString(16)).slice(-2); }).join("");
  }
  var fallbackConversation = newId();

  function payload(turn, status) {
    return JSON.stringify({
      turn_uid: turn.uid,
      conversation_id: turn.conversationId || fallbackConversation,
      question: turn.question.slice(0, 4000),
      answer: turn.answer.slice(0, 15000),
      status: status,
      page: turn.page
    });
  }

  function finish(turn, status) {
    var i = active.indexOf(turn);
    if (i === -1) return;
    active.splice(i, 1);
    originalFetch.call(window, LOG_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: payload(turn, status),
      keepalive: true
    }).catch(function () {});
  }

  function readEvent(turn, block) {
    var name = "message";
    var data = [];
    block.split("\n").forEach(function (line) {
      if (line.indexOf("event:") === 0) name = line.slice(6).trim();
      else if (line.indexOf("data:") === 0) data.push(line.slice(5).trim());
    });
    if (!data.length) return;
    var value;
    try { value = JSON.parse(data.join("\n")); } catch (e) { return; }
    if (!value) return;
    if (name === "meta" && value.conversationId) turn.conversationId = String(value.conversationId);
    else if (name === "delta" && value.text) turn.answer += value.text;
    else if (name === "error") {
      turn.failed = true;
      if (!turn.answer) turn.answer = String(value.message || "");
    }
  }

  function readStream(turn, response) {
    var reader = response.body.getReader();
    var decoder = new TextDecoder();
    var buffer = "";
    return (function next() {
      return reader.read().then(function (chunk) {
        if (chunk.done) return;
        buffer += decoder.decode(chunk.value, { stream: true });
        var blocks = buffer.split("\n\n");
        buffer = blocks.pop();
        blocks.forEach(function (block) { readEvent(turn, block); });
        return next();
      });
    })();
  }

  function record(request, body) {
    var messages = body.messages || [];
    var last = messages[messages.length - 1];
    if (!last || last.role !== "user" || !last.content) return;

    var turn = {
      uid: newId(),
      conversationId: body.conversationId ? String(body.conversationId) : "",
      question: String(last.content),
      answer: "",
      failed: false,
      page: location.pathname
    };
    active.push(turn);

    request.then(function (response) {
      var copy = response.clone();
      if (!response.ok) {
        return copy.json().catch(function () { return {}; }).then(function (error) {
          turn.failed = true;
          turn.answer = String((error && error.message) || "");
        });
      }
      return readStream(turn, copy);
    }).then(function () {
      finish(turn, turn.failed ? "error" : "ok");
    }, function (error) {
      // AbortError = the visitor reset the chat before the answer finished.
      var stopped = error && error.name === "AbortError";
      finish(turn, turn.answer || stopped ? "partial" : "error");
    });
  }

  window.fetch = function (input, init) {
    var request = originalFetch.apply(window, arguments);
    try {
      if (input === chatUrl && init && typeof init.body === "string") record(request, JSON.parse(init.body));
    } catch (e) { /* logging must never affect the chat */ }
    return request;
  };

  // Visitor leaves while the AI is still answering: keep what arrived so far.
  window.addEventListener("pagehide", function () {
    if (!navigator.sendBeacon) return;
    active.forEach(function (turn) { navigator.sendBeacon(LOG_URL, payload(turn, "partial")); });
  });
})();
