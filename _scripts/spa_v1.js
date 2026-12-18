// jQuery effects, before/after function names
var before = {slide: "slideDown", fade: "fadeIn", dunk: "show"}
var after = {slide: "slideUp", fade: "fadeOut", dunk: "hide"}

// detect which effect should be used for the loader.
function detectEffect(one, two, order, callback) {
    if ($(one).attr("zEffect") === "fade" && $(two).attr("zEffect") === "fade") {
        var layers = $(one).add(two);
        layers.stop(true, true);
        if (order === "after") {
            layers.fadeOut(220).promise().done(function() {
                if (typeof callback === "function") { callback(); }
            });
        } else {
            layers.fadeIn(180).promise().done(function() {
                if (typeof callback === "function") { callback(); }
            });
        }
        return;
    }
    // get the zEffect attribute from the tag.
    var effectType = $(one).attr("zEffect");
    // which one is it? before loading, or after loading effect.
    effectType = order == "after" ? after[effectType] : before[effectType];

    // if we found an existing effect.
    if (effectType) {
        // now, finally, the magic.
        $(one)[effectType](500, function() {
            $(two)[effectType](300, function() {
                if (callback && typeof(callback) == "function") {
                    callback();
                }
            });
        });
    } else {
        if (callback && typeof(callback) == "function") {
            callback();
        }
    }
}


// this function is used to get the html code from another page and,
// update the current page partially with the code.
function stringHTMLParse(doc, id, response) {
    // get the element's html code from the page to be loaded.
    var element = $(doc.getElementById(id)).html();

    // if the element exists on the current page, let's change its content
    // with newly obtained content.
    if ($("#"+id).length) {
        $("#"+id).html(element);
        if (id == "zPages") {
            $("#"+id).find("a").off("click").click(magicLinks);
        }
    }

    // if we are updating zTop tag, this means that the page title also should
    // be updated.
    if (id == "zTop") {
        document.title = $(doc.getElementsByTagName("title")[0]).first().text();
        var langcode = $(doc.getElementsByTagName("html")[0]).attr("lang");
        $("html").attr("lang", langcode);
        // replace canonical + hreflang links with the new page's ones
        $("head link[rel='canonical'], head link[rel='alternate'][hreflang]").remove();
        $(doc).find("head link[rel='canonical'], head link[rel='alternate'][hreflang]").each(function() {
            $("head").append($(this).clone());
        });
    }

    // if we are updating zContent tag, we should run some functions after updating,
    // because when new elements arrive, ultimate Z CSS/JS framework should rerun
    // itself for new classes to be created.
    if (id == "zContent" || id == "zHidden") {
        // zMobVSzWeb function searches for zMob-728="" or zMob-1224="" like custom
        // attributes that are speacial to ultimate Z. this should also need a rerun,
        // because when new elements arrive, they could also have these attributes on them.
        if (window.zAdmin) {
            zTable();
        }
        zNumber();
        zAnimate();
        newSystemPre();
        zMobVSzWeb();

        // zDetect function detects "pad-10" or "left-50" like classes and creates them
        // in the head tag, so when we load a new page, we need this function at a rerun.
        // so that the new classes should be created.
        zDetect();
        zTog();
        zRemove();
        zShadow();

        preMagic();
        magic();

        // if we have new links on our new page, lets assign them the magicLinks!
        // so that the proccess repeats itself, and no links should be load on itself.
        if (doc.getElementById("zContent") && doc.getElementById("zContent").getElementsByTagName("A").length > 0) {
            $("#zContent").find("a").off("click").click(magicLinks);
        }
    }
}

// Use the destination page's sidebar state for application groups and child links.
// Keep the existing nodes so click handlers, mobile controls and scroll position survive.
function syncAdminSidebar(doc) {
    var incoming = doc.getElementById("zSidebar");
    var current = document.getElementById("zSidebar");
    if (!incoming || !current) {
        return;
    }
    var scroll = current.querySelector('.z-app-scroll');
    var scrollTop = scroll ? scroll.scrollTop : 0;
    // Keep both panel nodes mounted so width and opacity transitions can run.
    ['.z-primary-sidebar', '.z-secondary-sidebar'].forEach(function(selector) {
        var panel = current.querySelector(selector);
        var replacement = incoming.querySelector(selector);
        if (panel && replacement) {
            panel.innerHTML = replacement.innerHTML;
            panel.className = replacement.className;
            ['aria-label', 'aria-hidden'].forEach(function(name) {
                if (replacement.hasAttribute(name)) { panel.setAttribute(name, replacement.getAttribute(name)); }
                else { panel.removeAttribute(name); }
            });
        }
    });
    current.className = incoming.className;
    current.dataset.split = incoming.dataset.split;
    document.body.classList.toggle('z-admin-split', incoming.dataset.split === '1');
    scroll = current.querySelector('.z-app-scroll');
    if (scroll) { scroll.scrollTop = scrollTop; }
    var styles = doc.querySelector('link[data-z-admin-nav]');
    var currentStyles = document.querySelector('link[data-z-admin-nav]');
    if (styles && currentStyles && currentStyles.href !== styles.href) { currentStyles.href = styles.href; }
    $(current).find('a').off('click').on('click', magicLinks);
}

// this function determines which tags should be loaded on a new page load.
function updatePage(page_url) {
    var requestId = (window.zSpaRequestId || 0) + 1;
    window.zSpaRequestId = requestId;
    if (window.zSpaRequest) { window.zSpaRequest.abort(); }
    window.zSpaRequest = $.ajax({ url:page_url, dataType:"html" }).done(function(response) {
        if (requestId !== window.zSpaRequestId) { return; }
        var doc = new DOMParser().parseFromString(response, "text/html");

        if (window.zAdmin) {
            syncAdminSidebar(doc);
        }

        // as it turns out, we have zTop, which holds each page's assets,
        // zBottom, which holds if we need some assets at the end,
        // and zContent, which actually holds the page's contents.
        // the parts of the theme around the content (header, hero, footer) change with the page and
        // the language too. They are replaced first: the scripts in zTop and the setup that runs after
        // zContent (zAnimate, zTog, ...) must find the new header and footer, not the removed ones
        stringHTMLParse(doc, "zBefore");
        stringHTMLParse(doc, "zAfter");
        stringHTMLParse(doc, "zFooter");
        stringHTMLParse(doc, "zTop");
        stringHTMLParse(doc, "zBottom");
        stringHTMLParse(doc, "zPages");
        stringHTMLParse(doc, "zContent", response);
        if (doc.documentElement.lang) {
            document.documentElement.lang = doc.documentElement.lang;
        }

        // update current URL
        window.currentURL = document.location.href.replace(document.location.hash, "").replace("#", "");

        if (window.zAdmin) {
            stringHTMLParse(doc, "zPageTitle");

            formButton();
        }

        // do we have extra javascript function to be run on the new page?
        // let's run it if we do, but we need to check if we have a function on the page at all.

        // Step 1: Get all script elements in the HTML document
        var scriptElements = document.querySelectorAll('script');

        // Step 2: Iterate through each script element
        scriptElements.forEach(function(script) {
            // Step 3: Parse the content of each script element
            var scriptContent = script.textContent || script.innerText;
            
            // Step 4: Extract JavaScript functions and execute those starting with "zPageJS"
            var functionRegex = /function\s+([^\(]+)/g;
            var match;
            while ((match = functionRegex.exec(scriptContent)) !== null) {
                var functionName = match[1];
                // Step 5: Check if the function name starts with "zPageJS" and execute it
                // a page script that fails must not leave the page behind the loader
                if (functionName.startsWith("zPageJS") && typeof window[functionName] === "function") {
                    try {
                        window[functionName]();
                    } catch (error) {
                        console.error(functionName, error);
                    }
                }
            }
        });

        // when we are done, we can finish the loading and lift it up.
        detectEffect("#zLoad2", "#zLoad1", "after", function() {
            if (typeof window.zLoadAfter == "function") {
                window.zLoadAfter(page_url);
            }
        });
    }).fail(function(xhr, status) {
        if (status !== "abort" && requestId === window.zSpaRequestId) {
            detectEffect("#zLoad2", "#zLoad1", "after");
        }
    });
}

// ok, this is where the magic happens.
// when we click on a link, we are redirected to this function.
function magicLinks(event) {
    var before_url = window.location.href;
    // let's get the page url first.
    var page_url = $(this).prop("href");
    // do we have a target?
    var page_target = $(this).prop("target");

    // let's check if this link is an inside-link.
    // which means that the link does not go to an outside website, or
    // it does not open with a new tab normally.
    var destination;
    try { destination = new URL(page_url, window.location.href); } catch (e) { return; }
    var checking = destination.origin === window.location.origin &&
    !this.hasAttribute("download") &&
    !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey &&
    page_url &&
    page_url !== "" &&
    !$(this).hasClass("forceLink") &&
    !$(this).attr("href").startsWith("#") &&
    page_target !== "_blank";

    // we did the checking.
    if (checking) {
        // prevent link's normal action.
        event.preventDefault();

        // Invalidate an in-flight response as soon as a newer navigation is requested.
        window.zSpaRequestId = (window.zSpaRequestId || 0) + 1;
        if (window.zSpaRequest) { window.zSpaRequest.abort(); }
        // change the url text on the url bar.
        window.history.pushState({}, "", page_url);

        if (window.zAdmin && $(window).width() < 1200) {
            $("#zSidebar").removeClass("is-open");
        }

        if (typeof window.zLoadPre == "function") {
            window.zLoadPre();
        }

        // now, load the loading page while we are doing all the bad stuff on the background.
        detectEffect("#zLoad1", "#zLoad2", "before", function() {
            (function(next) {
                $("html, body").scrollTop(0);
                if (typeof window.zLoadBefore == "function") {
                    window.zLoadBefore(page_url, event.target, next, before_url);
                } else {
                    next();
                }
            }(function() {
                // that bad stuff starts here.
                if (window.location.href === page_url) { updatePage(page_url); }
            }));
        });
    }

    // done!
}

function formButton() {
    var scroll = $(window).scrollTop();
    var ButtonPos1 = $(".ButtonPos1");
    var ButtonPos2 = $(".ButtonPos2");

    if (ButtonPos2 && ButtonPos1) {
        if (ButtonPos2.offset() && ButtonPos2.offset().top < (scroll + $(window).height() - ButtonPos2.height() - 20)) {
            ButtonPos1.hide();
        } else {
            ButtonPos1.show();
        }
    }
}

$(document).ready(function() {
    // assign each link on the page the magic!
    // Delegation also covers links replaced in theme headers/footers and dynamically added content.
    $(document).off("click.zSpa", "a").on("click.zSpa", "a", function(event) {
        if (!event.isDefaultPrevented()) { magicLinks.call(this,event); }
    });
    formButton();
    window.currentURL = document.location.href.replace(document.location.hash, "").replace("#", "");
});

$(window).on("load", function () {
    // on page load, we should always lift our loading screen.
    detectEffect("#zLoad0_2", "#zLoad0_1", "after");
});

$(window).on("popstate", function (e) {
    var new_url = document.location.href.replace(document.location.hash, "").replace("#", "");
    if (new_url !== window.currentURL) {
        detectEffect("#zLoad1", "#zLoad2", "before");
        updatePage(new_url);
        window.scrollTo({ top: 0 });
    }
});

$(window).scroll(function(){
    formButton();
});

$(window).resize(function(){
    formButton();
});
