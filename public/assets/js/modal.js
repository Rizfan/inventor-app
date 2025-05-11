let triggers=document.querySelector("[data-toggle='modal']") && document.querySelectorAll("[data-toggle='modal']").forEach((function(e) {
    var t = document.querySelector(e.getAttribute("data-target"));
    e.addEventListener("click", (function() {
        if (console.log(t.getAttribute("aria-hidden")),
        "true" == t.getAttribute("aria-hidden")) {
            t.setAttribute("aria-hidden", "false");
            var r = document.createElement("div");
            r.classList.add("opacity-0", "z-[999]", "fixed", "bg-black", "top-0", "left-0", "w-screen", "h-screen", "transition-opacity", "ease-linear"),
            r.setAttribute("modal-backdrop", e.getAttribute("data-target")),
            document.body.appendChild(r),
            r.classList.add("opacity-50"),
            r.classList.remove("opacity-0")
        } else {
            t.setAttribute("aria-hidden", "true"),
            document.querySelector("[modal-backdrop='" + e.getAttribute("data-target") + "']").remove()
        }
        t.classList.toggle("hidden"),
        t.classList.toggle("opacity-0"),
        t.classList.toggle("block"),
        t.firstElementChild.classList.toggle("-translate-y-[52px]"),
        t.firstElementChild.classList.toggle("transform-none")
    }
    ))
  }));