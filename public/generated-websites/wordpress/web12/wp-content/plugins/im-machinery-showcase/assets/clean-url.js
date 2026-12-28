(function () {
    "use strict";
    function slugify(text) {
        return String(text || "product")
            .normalize("NFKD")
            .replace(/[^\w\s-]/g, "")
            .trim()
            .toLowerCase()
            .replace(/\s+/g, "-")
            .replace(/-+/g, "-");
    }
    function cleanHash() {
        var hash = window.location.hash || "";
        var match = hash.match(/^#!\/(.+?)\/p\/([0-9]+)/i);
        if (!match) return;
        var name = slugify(decodeURIComponent(match[1]));
        var id = match[2];
        history.replaceState({}, document.title, "/store/" + name + "-p" + id + "/");
    }
    window.addEventListener("hashchange", cleanHash);
    setTimeout(cleanHash, 1500);
})();