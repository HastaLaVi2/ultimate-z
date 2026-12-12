// ultimate Z default theme: menu, background forms, search, favorites
(function () {
    "use strict";

    function ready(fn) {
        if (document.readyState !== "loading") { fn(); } else { document.addEventListener("DOMContentLoaded", fn); }
    }

    function post(url, body) {
        return fetch(url, {
            method: "POST",
            body: body,
            credentials: "same-origin",
            headers: { "X-Requested-With": "XMLHttpRequest" }
        }).then(function (r) { return r.text(); });
    }

    function message(form, text, ok) {
        var box = form.querySelector(".zt-message");
        if (!box) {
            box = document.createElement("div");
            box.className = "zt-message";
            form.appendChild(box);
        }
        box.innerHTML = "";
        if (!text) { return; }
        var alert = document.createElement("div");
        alert.className = "zAlert" + (ok ? " success" : "");
        alert.textContent = text;
        box.appendChild(alert);
    }

    /*
        forms sent in the background, by the shape of the answer of their starter:
          data-zt-form="text"   "Change has been made." (data-zt-done) or an error text / "ERROR…"
          data-zt-form="tilde"  "1~message~SUCCESS" or "1~message~ERROR"
          data-zt-form="json"   {"type": "success"|"error", "message": "…"}
        data-zt-reload="1" reloads the page after success, data-zt-success="#id" shows that element instead of the form.
    */
    function parse(kind, form, text) {
        text = (text || "").trim();
        if (kind === "json") {
            try { var data = JSON.parse(text); return { ok: data.type === "success", text: data.message || "" }; }
            catch (e) { return { ok: false, text: text }; }
        }
        if (kind === "tilde") {
            var parts = text.split("~");
            var status = (parts[2] || parts[parts.length - 1] || "").trim();
            return { ok: status === "SUCCESS", text: (parts[1] || parts[0] || "").trim() };
        }
        if (text.indexOf("ERROR") === 0) { return { ok: false, text: text.substr(5) }; }
        var done = form.getAttribute("data-zt-done");
        return { ok: done ? text === done : true, text: text };
    }

    function sameFields(form) {
        var fields = form.querySelectorAll("[data-zt-same]");
        for (var i = 0; i < fields.length; i++) {
            var other = form.querySelector("[name='" + fields[i].getAttribute("data-zt-same") + "']");
            fields[i].setCustomValidity(other && other.value !== fields[i].value ? (document.documentElement.lang === "tr" ? "Şifreler eşleşmiyor." : "Passwords do not match.") : "");
        }
    }

    ready(function () {
        var header = document.getElementById("zt-header");

        // sticky header gets a shadow after scrolling
        window.addEventListener("scroll", function () {
            if (header) { header.classList.toggle("zt-scrolled", window.scrollY > 8); }
        }, { passive: true });

        // mobile menu
        var burger = document.querySelector(".zt-burger");
        if (burger && header) {
            burger.addEventListener("click", function () {
                var open = header.classList.toggle("zt-open");
                burger.setAttribute("aria-expanded", open ? "true" : "false");
            });
        }

        // background forms
        document.addEventListener("input", function (e) {
            var form = e.target.form;
            if (form && form.querySelector("[data-zt-same]")) { sameFields(form); }
        });
        document.addEventListener("submit", function (e) {
            var form = e.target;
            var kind = form.getAttribute("data-zt-form");
            if (!kind) { return; }
            e.preventDefault();
            sameFields(form);
            if (!form.reportValidity()) { return; }
            var button = form.querySelector("button:not([type=button])");
            if (button) { button.disabled = true; }
            message(form, "");
            post(form.getAttribute("action") || location.href, new FormData(form)).then(function (text) {
                var result = parse(kind, form, text);
                if (result.ok && form.getAttribute("data-zt-reload")) { location.reload(); return; }
                if (result.ok && form.getAttribute("data-zt-success")) {
                    var target = document.querySelector(form.getAttribute("data-zt-success"));
                    if (target) { form.hidden = true; target.hidden = false; target.scrollIntoView({ behavior: "smooth", block: "start" }); return; }
                }
                message(form, result.text, result.ok);
                if (result.ok && form.querySelector("input[type=password]")) { form.reset(); }
            }).catch(function () {
                message(form, document.documentElement.lang === "tr" ? "Bağlantı hatası, tekrar deneyin." : "Connection error, try again.", false);
            }).finally(function () {
                if (button) { button.disabled = false; }
            });
        });

        // favorites (the heart on products)
        document.addEventListener("click", function (e) {
            var button = e.target.closest("[data-zt-favorite]");
            if (!button) { return; }
            e.preventDefault();
            var on = button.getAttribute("aria-pressed") !== "true";
            var body = new FormData();
            body.append("form_type", "change-favorite");
            body.append("id_page", button.getAttribute("data-zt-favorite"));
            body.append("operation", on ? "plus" : "minus");
            post(location.href, body).then(function () {
                document.querySelectorAll("[data-zt-favorite='" + button.getAttribute("data-zt-favorite") + "']").forEach(function (b) {
                    b.setAttribute("aria-pressed", on ? "true" : "false");
                    b.classList.toggle("zt-on", on);
                    var icon = b.querySelector("i");
                    if (icon) { icon.className = (on ? "fa-solid" : "fa-regular") + " fa-heart"; }
                });
            });
        });

        // search suggestions
        document.querySelectorAll("[data-zt-search]").forEach(function (form) {
            var input = form.querySelector("input");
            var list = form.querySelector(".zt-search-results");
            var timer = null;
            var last = "";
            function render(items) {
                list.innerHTML = "";
                if (!items.length) { list.hidden = true; return; }
                items.forEach(function (item) {
                    var a = document.createElement("a");
                    a.href = item.url;
                    var pic = document.createElement("span");
                    pic.className = "zt-search-pic";
                    if (item.image) { pic.style.backgroundImage = "url('" + item.image.replace(/'/g, "%27") + "')"; }
                    var name = document.createElement("span");
                    name.textContent = item.name;
                    a.appendChild(pic);
                    a.appendChild(name);
                    list.appendChild(a);
                });
                list.hidden = false;
            }
            input.addEventListener("input", function () {
                clearTimeout(timer);
                var value = input.value.trim();
                if (value.length < 2) { render([]); return; }
                timer = setTimeout(function () {
                    if (value === last) { return; }
                    last = value;
                    var body = new FormData();
                    body.append("form_type", "search-suggest");
                    body.append("value", value);
                    post(location.href, body).then(function (text) {
                        try { render(JSON.parse(text)); } catch (err) { render([]); }
                    });
                }, 220);
            });
            form.addEventListener("submit", function (e) {
                e.preventDefault();
                var first = list.querySelector("a");
                if (first) { location.href = first.href; }
            });
            document.addEventListener("click", function (e) {
                if (!form.contains(e.target)) { list.hidden = true; }
            });
        });
    });
})();
