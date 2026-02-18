(function ($) {
  $.attrFn = $.attrFn || {};

  // navigator.userAgent.toLowerCase() isn't reliable for Chrome installs
  // on mobile devices. As such, we will create a boolean isChromeDesktop
  // The reason that we need to do this is because Chrome annoyingly
  // purports support for touch events even if the underlying hardware
  // does not!
  var agent = navigator.userAgent.toLowerCase(),
    isChromeDesktop =
      agent.indexOf("chrome") > -1 &&
      (agent.indexOf("windows") > -1 || agent.indexOf("macintosh") > -1 || agent.indexOf("linux") > -1) &&
      agent.indexOf("mobile") < 0 &&
      agent.indexOf("android") < 0,
    settings = {
      tap_pixel_range: 5,
      swipe_h_threshold: 50,
      swipe_v_threshold: 50,
      taphold_threshold: 750,
      doubletap_int: 500,

      touch_capable: "ontouchstart" in window && !isChromeDesktop,
      orientation_support: "orientation" in window && "onorientationchange" in window,

      startevent: "ontouchstart" in window && !isChromeDesktop ? "touchstart" : "mousedown",
      endevent: "ontouchstart" in window && !isChromeDesktop ? "touchend" : "mouseup",
      moveevent: "ontouchstart" in window && !isChromeDesktop ? "touchmove" : "mousemove",
      tapevent: "ontouchstart" in window && !isChromeDesktop ? "tap" : "click",
      scrollevent: "ontouchstart" in window && !isChromeDesktop ? "touchmove" : "scroll",

      hold_timer: null,
      tap_timer: null,
    };

  // Convenience functions:
  $.isTouchCapable = function () {
    return settings.touch_capable;
  };
  $.getStartEvent = function () {
    return settings.startevent;
  };
  $.getEndEvent = function () {
    return settings.endevent;
  };
  $.getMoveEvent = function () {
    return settings.moveevent;
  };
  $.getTapEvent = function () {
    return settings.tapevent;
  };
  $.getScrollEvent = function () {
    return settings.scrollevent;
  };

  // Add Event shortcuts:
  $.each(
    [
      "tapstart",
      "tapend",
      "tapmove",
      "tap",
      "tap2",
      "tap3",
      "tap4",
      "singletap",
      "doubletap",
      "taphold",
      "swipe",
      "swipeup",
      "swiperight",
      "swipedown",
      "swipeleft",
      "swipeend",
      "scrollstart",
      "scrollend",
      "orientationchange",
    ],
    function (i, name) {
      $.fn[name] = function (fn) {
        return fn ? this.on(name, fn) : this.trigger(name);
      };

      $.attrFn[name] = true;
    }
  );

  // tapstart Event:
  $.event.special.tapstart = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject);

      $this.on(settings.startevent, function tapStartFunc(e) {
        $this.data("callee", tapStartFunc);
        if (e.which && e.which !== 1) {
          return false;
        }

        var origEvent = e.originalEvent,
          touchData = {
            position: {
              x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
              y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
            },
            offset: {
              x: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                : Math.round(e.pageX - $this.offset().left),
              y: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                : Math.round(e.pageY - $this.offset().top),
            },
            time: Date.now(),
            target: e.target,
          };

        triggerCustomEvent(thisObject, "tapstart", e, touchData);
        return true;
      });
    },

    remove: function () {
      $(this).off(settings.startevent, $(this).data.callee);
    },
  };

  // tapmove Event:
  $.event.special.tapmove = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject);

      $this.on(settings.moveevent, function tapMoveFunc(e) {
        $this.data("callee", tapMoveFunc);

        var origEvent = e.originalEvent,
          touchData = {
            position: {
              x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
              y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
            },
            offset: {
              x: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                : Math.round(e.pageX - $this.offset().left),
              y: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                : Math.round(e.pageY - $this.offset().top),
            },
            time: Date.now(),
            target: e.target,
          };

        triggerCustomEvent(thisObject, "tapmove", e, touchData);
        return true;
      });
    },
    remove: function () {
      $(this).off(settings.moveevent, $(this).data.callee);
    },
  };

  // tapend Event:
  $.event.special.tapend = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject);

      $this.on(settings.endevent, function tapEndFunc(e) {
        // Touch event data:
        $this.data("callee", tapEndFunc);

        var origEvent = e.originalEvent;
        var touchData = {
          position: {
            x: settings.touch_capable ? origEvent.changedTouches[0].screenX : e.screenX,
            y: settings.touch_capable ? origEvent.changedTouches[0].screenY : e.screenY,
          },
          offset: {
            x: settings.touch_capable
              ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
              : Math.round(e.pageX - $this.offset().left),
            y: settings.touch_capable ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top) : Math.round(e.pageY - $this.offset().top),
          },
          time: Date.now(),
          target: e.target,
        };
        triggerCustomEvent(thisObject, "tapend", e, touchData);
        return true;
      });
    },
    remove: function () {
      $(this).off(settings.endevent, $(this).data.callee);
    },
  };

  // taphold Event:
  $.event.special.taphold = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject),
        origTarget,
        start_pos = {
          x: 0,
          y: 0,
        },
        end_x = 0,
        end_y = 0;

      $this
        .on(settings.startevent, function tapHoldFunc1(e) {
          if (e.which && e.which !== 1) {
            return false;
          } else {
            $this.data("tapheld", false);
            origTarget = e.target;

            var origEvent = e.originalEvent;
            var start_time = Date.now(),
              startPosition = {
                x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
                y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
              },
              startOffset = {
                x: settings.touch_capable ? origEvent.touches[0].pageX - origEvent.touches[0].target.offsetLeft : e.offsetX,
                y: settings.touch_capable ? origEvent.touches[0].pageY - origEvent.touches[0].target.offsetTop : e.offsetY,
              };

            start_pos.x = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageX : e.pageX;
            start_pos.y = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageY : e.pageY;

            end_x = start_pos.x;
            end_y = start_pos.y;

            settings.hold_timer = window.setTimeout(function () {
              var diff_x = start_pos.x - end_x,
                diff_y = start_pos.y - end_y;

              if (
                e.target == origTarget &&
                ((start_pos.x == end_x && start_pos.y == end_y) ||
                  (diff_x >= -settings.tap_pixel_range &&
                    diff_x <= settings.tap_pixel_range &&
                    diff_y >= -settings.tap_pixel_range &&
                    diff_y <= settings.tap_pixel_range))
              ) {
                $this.data("tapheld", true);

                var end_time = Date.now(),
                  endPosition = {
                    x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
                    y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
                  },
                  endOffset = {
                    x: settings.touch_capable
                      ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                      : Math.round(e.pageX - $this.offset().left),
                    y: settings.touch_capable
                      ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                      : Math.round(e.pageY - $this.offset().top),
                  };
                var duration = end_time - start_time;

                // Build the touch data:
                var touchData = {
                  startTime: start_time,
                  endTime: end_time,
                  startPosition: startPosition,
                  startOffset: startOffset,
                  endPosition: endPosition,
                  endOffset: endOffset,
                  duration: duration,
                  target: e.target,
                };
                $this.data("callee1", tapHoldFunc1);
                triggerCustomEvent(thisObject, "taphold", e, touchData);
              }
            }, settings.taphold_threshold);

            return true;
          }
        })
        .on(settings.endevent, function tapHoldFunc2() {
          $this.data("callee2", tapHoldFunc2);
          $this.data("tapheld", false);
          window.clearTimeout(settings.hold_timer);
        })
        .on(settings.moveevent, function tapHoldFunc3(e) {
          $this.data("callee3", tapHoldFunc3);

          end_x = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageX : e.pageX;
          end_y = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageY : e.pageY;
        });
    },

    remove: function () {
      $(this)
        .off(settings.startevent, $(this).data.callee1)
        .off(settings.endevent, $(this).data.callee2)
        .off(settings.moveevent, $(this).data.callee3);
    },
  };

  // doubletap Event:
  $.event.special.doubletap = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject),
        origTarget,
        action,
        firstTap = null,
        origEvent,
        cooloff,
        cooling = false;

      $this
        .on(settings.startevent, function doubleTapFunc1(e) {
          if (e.which && e.which !== 1) {
            return false;
          }
          $this.data("doubletapped", false);
          origTarget = e.target;
          $this.data("callee1", doubleTapFunc1);

          origEvent = e.originalEvent;
          if (!firstTap) {
            firstTap = {
              position: {
                x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
                y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
              },
              offset: {
                x: settings.touch_capable
                  ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                  : Math.round(e.pageX - $this.offset().left),
                y: settings.touch_capable
                  ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                  : Math.round(e.pageY - $this.offset().top),
              },
              time: Date.now(),
              target: e.target,
            };
          }

          return true;
        })
        .on(settings.endevent, function doubleTapFunc2(e) {
          var now = Date.now();
          var lastTouch = $this.data("lastTouch") || now + 1;
          var delta = now - lastTouch;
          window.clearTimeout(action);
          $this.data("callee2", doubleTapFunc2);

          if (delta < settings.doubletap_int && e.target == origTarget && delta > 100) {
            $this.data("doubletapped", true);
            window.clearTimeout(settings.tap_timer);

            // Now get the current event:
            var lastTap = {
              position: {
                x: settings.touch_capable ? e.originalEvent.changedTouches[0].screenX : e.screenX,
                y: settings.touch_capable ? e.originalEvent.changedTouches[0].screenY : e.screenY,
              },
              offset: {
                x: settings.touch_capable
                  ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                  : Math.round(e.pageX - $this.offset().left),
                y: settings.touch_capable
                  ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                  : Math.round(e.pageY - $this.offset().top),
              },
              time: Date.now(),
              target: e.target,
            };

            var touchData = {
              firstTap: firstTap,
              secondTap: lastTap,
              interval: lastTap.time - firstTap.time,
            };

            if (!cooling) {
              triggerCustomEvent(thisObject, "doubletap", e, touchData);
              firstTap = null;
            }

            cooling = true;

            cooloff = window.setTimeout(function () {
              cooling = false;
            }, settings.doubletap_int);
          } else {
            $this.data("lastTouch", now);
            action = window.setTimeout(
              function () {
                firstTap = null;
                window.clearTimeout(action);
              },
              settings.doubletap_int,
              [e]
            );
          }
          $this.data("lastTouch", now);
        });
    },
    remove: function () {
      $(this).off(settings.startevent, $(this).data.callee1).off(settings.endevent, $(this).data.callee2);
    },
  };

  // singletap Event:
  // This is used in conjuction with doubletap when both events are needed on the same element
  $.event.special.singletap = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject),
        origTarget = null,
        startTime = null,
        start_pos = {
          x: 0,
          y: 0,
        };

      $this
        .on(settings.startevent, function singleTapFunc1(e) {
          if (e.which && e.which !== 1) {
            return false;
          } else {
            startTime = Date.now();
            origTarget = e.target;
            $this.data("callee1", singleTapFunc1);

            // Get the start x and y position:
            start_pos.x = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageX : e.pageX;
            start_pos.y = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageY : e.pageY;
            return true;
          }
        })
        .on(settings.endevent, function singleTapFunc2(e) {
          $this.data("callee2", singleTapFunc2);
          if (e.target == origTarget) {
            // Get the end point:
            var end_pos_x = e.originalEvent.changedTouches ? e.originalEvent.changedTouches[0].pageX : e.pageX;
            var end_pos_y = e.originalEvent.changedTouches ? e.originalEvent.changedTouches[0].pageY : e.pageY;

            // We need to check if it was a taphold:

            settings.tap_timer = window.setTimeout(function () {
              if (!$this.data("doubletapped") && !$this.data("tapheld") && start_pos.x == end_pos_x && start_pos.y == end_pos_y) {
                var origEvent = e.originalEvent;
                var touchData = {
                  position: {
                    x: settings.touch_capable ? origEvent.changedTouches[0].screenX : e.screenX,
                    y: settings.touch_capable ? origEvent.changedTouches[0].screenY : e.screenY,
                  },
                  offset: {
                    x: settings.touch_capable
                      ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                      : Math.round(e.pageX - $this.offset().left),
                    y: settings.touch_capable
                      ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                      : Math.round(e.pageY - $this.offset().top),
                  },
                  time: Date.now(),
                  target: e.target,
                };

                // Was it a taphold?
                if (touchData.time - startTime < settings.taphold_threshold) {
                  triggerCustomEvent(thisObject, "singletap", e, touchData);
                }
              }
            }, settings.doubletap_int);
          }
        });
    },

    remove: function () {
      $(this).off(settings.startevent, $(this).data.callee1).off(settings.endevent, $(this).data.callee2);
    },
  };

  // tap Event:
  $.event.special.tap = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject),
        started = false,
        origTarget = null,
        start_time,
        start_pos = {
          x: 0,
          y: 0,
        },
        touches;

      $this
        .on(settings.startevent, function tapFunc1(e) {
          $this.data("callee1", tapFunc1);

          if (e.which && e.which !== 1) {
            return false;
          } else {
            started = true;
            start_pos.x = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageX : e.pageX;
            start_pos.y = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageY : e.pageY;
            start_time = Date.now();
            origTarget = e.target;

            touches = e.originalEvent.targetTouches ? e.originalEvent.targetTouches : [e];
            return true;
          }
        })
        .on(settings.endevent, function tapFunc2(e) {
          $this.data("callee2", tapFunc2);

          // Only trigger if they've started, and the target matches:
          var end_x = e.originalEvent.targetTouches ? e.originalEvent.changedTouches[0].pageX : e.pageX,
            end_y = e.originalEvent.targetTouches ? e.originalEvent.changedTouches[0].pageY : e.pageY,
            diff_x = start_pos.x - end_x,
            diff_y = start_pos.y - end_y,
            eventName;

          if (
            origTarget == e.target &&
            started &&
            Date.now() - start_time < settings.taphold_threshold &&
            ((start_pos.x == end_x && start_pos.y == end_y) ||
              (diff_x >= -settings.tap_pixel_range &&
                diff_x <= settings.tap_pixel_range &&
                diff_y >= -settings.tap_pixel_range &&
                diff_y <= settings.tap_pixel_range))
          ) {
            var origEvent = e.originalEvent;
            var touchData = [];

            for (var i = 0; i < touches.length; i++) {
              var touch = {
                position: {
                  x: settings.touch_capable ? origEvent.changedTouches[i].screenX : e.screenX,
                  y: settings.touch_capable ? origEvent.changedTouches[i].screenY : e.screenY,
                },
                offset: {
                  x: settings.touch_capable
                    ? Math.round(origEvent.changedTouches[i].pageX - $this.offset().left)
                    : Math.round(e.pageX - $this.offset().left),
                  y: settings.touch_capable
                    ? Math.round(origEvent.changedTouches[i].pageY - $this.offset().top)
                    : Math.round(e.pageY - $this.offset().top),
                },
                time: Date.now(),
                target: e.target,
              };

              touchData.push(touch);
            }

            triggerCustomEvent(thisObject, "tap", e, touchData);
          }
        });
    },

    remove: function () {
      $(this).off(settings.startevent, $(this).data.callee1).off(settings.endevent, $(this).data.callee2);
    },
  };

  // swipe Event (also handles swipeup, swiperight, swipedown and swipeleft):
  $.event.special.swipe = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject),
        started = false,
        hasSwiped = false,
        originalCoord = {
          x: 0,
          y: 0,
        },
        finalCoord = {
          x: 0,
          y: 0,
        },
        startEvnt;

      // Screen touched, store the original coordinate

      function touchStart(e) {
        $this = $(e.currentTarget);
        $this.data("callee1", touchStart);
        originalCoord.x = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageX : e.pageX;
        originalCoord.y = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageY : e.pageY;
        finalCoord.x = originalCoord.x;
        finalCoord.y = originalCoord.y;
        started = true;
        var origEvent = e.originalEvent;
        // Read event data into our startEvt:
        startEvnt = {
          position: {
            x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
            y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
          },
          offset: {
            x: settings.touch_capable
              ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
              : Math.round(e.pageX - $this.offset().left),
            y: settings.touch_capable ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top) : Math.round(e.pageY - $this.offset().top),
          },
          time: Date.now(),
          target: e.target,
        };
      }

      // Store coordinates as finger is swiping

      function touchMove(e) {
        $this = $(e.currentTarget);
        $this.data("callee2", touchMove);
        finalCoord.x = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageX : e.pageX;
        finalCoord.y = e.originalEvent.targetTouches ? e.originalEvent.targetTouches[0].pageY : e.pageY;

        var swipedir;

        // We need to check if the element to which the event was bound contains a data-xthreshold | data-vthreshold:
        var ele_x_threshold = $this.parent().data("xthreshold") ? $this.parent().data("xthreshold") : $this.data("xthreshold"),
          ele_y_threshold = $this.parent().data("ythreshold") ? $this.parent().data("ythreshold") : $this.data("ythreshold"),
          h_threshold =
            typeof ele_x_threshold !== "undefined" && ele_x_threshold !== false && parseInt(ele_x_threshold)
              ? parseInt(ele_x_threshold)
              : settings.swipe_h_threshold,
          v_threshold =
            typeof ele_y_threshold !== "undefined" && ele_y_threshold !== false && parseInt(ele_y_threshold)
              ? parseInt(ele_y_threshold)
              : settings.swipe_v_threshold;

        if (originalCoord.y > finalCoord.y && originalCoord.y - finalCoord.y > v_threshold) {
          swipedir = "swipeup";
        }
        if (originalCoord.x < finalCoord.x && finalCoord.x - originalCoord.x > h_threshold) {
          swipedir = "swiperight";
        }
        if (originalCoord.y < finalCoord.y && finalCoord.y - originalCoord.y > v_threshold) {
          swipedir = "swipedown";
        }
        if (originalCoord.x > finalCoord.x && originalCoord.x - finalCoord.x > h_threshold) {
          swipedir = "swipeleft";
        }
        if (swipedir != undefined && started) {
          originalCoord.x = 0;
          originalCoord.y = 0;
          finalCoord.x = 0;
          finalCoord.y = 0;
          started = false;

          // Read event data into our endEvnt:
          var origEvent = e.originalEvent;
          var endEvnt = {
            position: {
              x: settings.touch_capable ? origEvent.touches[0].screenX : e.screenX,
              y: settings.touch_capable ? origEvent.touches[0].screenY : e.screenY,
            },
            offset: {
              x: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                : Math.round(e.pageX - $this.offset().left),
              y: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                : Math.round(e.pageY - $this.offset().top),
            },
            time: Date.now(),
            target: e.target,
          };

          // Calculate the swipe amount (normalized):
          var xAmount = Math.abs(startEvnt.position.x - endEvnt.position.x),
            yAmount = Math.abs(startEvnt.position.y - endEvnt.position.y);

          var touchData = {
            startEvnt: startEvnt,
            endEvnt: endEvnt,
            direction: swipedir.replace("swipe", ""),
            xAmount: xAmount,
            yAmount: yAmount,
            duration: endEvnt.time - startEvnt.time,
          };
          hasSwiped = true;
          $this.trigger("swipe", touchData).trigger(swipedir, touchData);
        }
      }

      function touchEnd(e) {
        $this = $(e.currentTarget);
        var swipedir = "";
        $this.data("callee3", touchEnd);
        if (hasSwiped) {
          // We need to check if the element to which the event was bound contains a data-xthreshold | data-vthreshold:
          var ele_x_threshold = $this.data("xthreshold"),
            ele_y_threshold = $this.data("ythreshold"),
            h_threshold =
              typeof ele_x_threshold !== "undefined" && ele_x_threshold !== false && parseInt(ele_x_threshold)
                ? parseInt(ele_x_threshold)
                : settings.swipe_h_threshold,
            v_threshold =
              typeof ele_y_threshold !== "undefined" && ele_y_threshold !== false && parseInt(ele_y_threshold)
                ? parseInt(ele_y_threshold)
                : settings.swipe_v_threshold;

          var origEvent = e.originalEvent;
          var endEvnt = {
            position: {
              x: settings.touch_capable ? origEvent.changedTouches[0].screenX : e.screenX,
              y: settings.touch_capable ? origEvent.changedTouches[0].screenY : e.screenY,
            },
            offset: {
              x: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageX - $this.offset().left)
                : Math.round(e.pageX - $this.offset().left),
              y: settings.touch_capable
                ? Math.round(origEvent.changedTouches[0].pageY - $this.offset().top)
                : Math.round(e.pageY - $this.offset().top),
            },
            time: Date.now(),
            target: e.target,
          };

          // Read event data into our endEvnt:
          if (startEvnt.position.y > endEvnt.position.y && startEvnt.position.y - endEvnt.position.y > v_threshold) {
            swipedir = "swipeup";
          }
          if (startEvnt.position.x < endEvnt.position.x && endEvnt.position.x - startEvnt.position.x > h_threshold) {
            swipedir = "swiperight";
          }
          if (startEvnt.position.y < endEvnt.position.y && endEvnt.position.y - startEvnt.position.y > v_threshold) {
            swipedir = "swipedown";
          }
          if (startEvnt.position.x > endEvnt.position.x && startEvnt.position.x - endEvnt.position.x > h_threshold) {
            swipedir = "swipeleft";
          }

          // Calculate the swipe amount (normalized):
          var xAmount = Math.abs(startEvnt.position.x - endEvnt.position.x),
            yAmount = Math.abs(startEvnt.position.y - endEvnt.position.y);

          var touchData = {
            startEvnt: startEvnt,
            endEvnt: endEvnt,
            direction: swipedir.replace("swipe", ""),
            xAmount: xAmount,
            yAmount: yAmount,
            duration: endEvnt.time - startEvnt.time,
          };
          $this.trigger("swipeend", touchData);
        }

        started = false;
        hasSwiped = false;
      }

      $this.on(settings.startevent, touchStart);
      $this.on(settings.moveevent, touchMove);
      $this.on(settings.endevent, touchEnd);
    },

    remove: function () {
      $(this)
        .off(settings.startevent, $(this).data.callee1)
        .off(settings.moveevent, $(this).data.callee2)
        .off(settings.endevent, $(this).data.callee3);
    },
  };

  // scrollstart Event (also handles scrollend):
  $.event.special.scrollstart = {
    setup: function () {
      var thisObject = this,
        $this = $(thisObject),
        scrolling,
        timer;

      function trigger(event, state) {
        scrolling = state;
        triggerCustomEvent(thisObject, scrolling ? "scrollstart" : "scrollend", event);
      }

      // iPhone triggers scroll after a small delay; use touchmove instead
      $this.on(settings.scrollevent, function scrollFunc(event) {
        $this.data("callee", scrollFunc);

        if (!scrolling) {
          trigger(event, true);
        }

        clearTimeout(timer);
        timer = setTimeout(function () {
          trigger(event, false);
        }, 50);
      });
    },

    remove: function () {
      $(this).off(settings.scrollevent, $(this).data.callee);
    },
  };

  // This is the orientation change (largely borrowed from jQuery Mobile):
  var win = $(window),
    special_event,
    get_orientation,
    last_orientation,
    initial_orientation_is_landscape,
    initial_orientation_is_default,
    portrait_map = {
      0: true,
      180: true,
    };

  if (settings.orientation_support) {
    var ww = window.innerWidth || win.width(),
      wh = window.innerHeight || win.height(),
      landscape_threshold = 50;

    initial_orientation_is_landscape = ww > wh && ww - wh > landscape_threshold;
    initial_orientation_is_default = portrait_map[window.orientation];

    if (
      (initial_orientation_is_landscape && initial_orientation_is_default) ||
      (!initial_orientation_is_landscape && !initial_orientation_is_default)
    ) {
      portrait_map = {
        "-90": true,
        90: true,
      };
    }
  }

  $.event.special.orientationchange = special_event = {
    setup: function () {
      // If the event is supported natively, return false so that jQuery
      // will on to the event using DOM methods.
      if (settings.orientation_support) {
        return false;
      }

      // Get the current orientation to avoid initial double-triggering.
      last_orientation = get_orientation();

      win.on("throttledresize", handler);
      return true;
    },
    teardown: function () {
      if (settings.orientation_support) {
        return false;
      }

      win.off("throttledresize", handler);
      return true;
    },
    add: function (handleObj) {
      // Save a reference to the bound event handler.
      var old_handler = handleObj.handler;

      handleObj.handler = function (event) {
        event.orientation = get_orientation();
        return old_handler.apply(this, arguments);
      };
    },
  };

  // If the event is not supported natively, this handler will be bound to
  // the window resize event to simulate the orientationchange event.

  function handler() {
    // Get the current orientation.
    var orientation = get_orientation();

    if (orientation !== last_orientation) {
      // The orientation has changed, so trigger the orientationchange event.
      last_orientation = orientation;
      win.trigger("orientationchange");
    }
  }

  $.event.special.orientationchange.orientation = get_orientation = function () {
    var isPortrait = true,
      elem = document.documentElement;

    if (settings.orientation_support) {
      isPortrait = portrait_map[window.orientation];
    } else {
      isPortrait = elem && elem.clientWidth / elem.clientHeight < 1.1;
    }

    return isPortrait ? "portrait" : "landscape";
  };

  // throttle Handler:
  $.event.special.throttledresize = {
    setup: function () {
      $(this).on("resize", throttle_handler);
    },
    teardown: function () {
      $(this).off("resize", throttle_handler);
    },
  };

  var throttle = 250,
    throttle_handler = function () {
      curr = Date.now();
      diff = curr - lastCall;

      if (diff >= throttle) {
        lastCall = curr;
        $(this).trigger("throttledresize");
      } else {
        if (heldCall) {
          window.clearTimeout(heldCall);
        }

        // Promise a held call will still execute
        heldCall = window.setTimeout(handler, throttle - diff);
      }
    },
    lastCall = 0,
    heldCall,
    curr,
    diff;

  // Trigger a custom event:

  function triggerCustomEvent(obj, eventType, event, touchData) {
    var originalType = event.type;
    event.type = eventType;

    $.event.dispatch.call(obj, event, touchData);
    event.type = originalType;
  }

  // Correctly on anything we've overloaded:
  $.each(
    {
      scrollend: "scrollstart",
      swipeup: "swipe",
      swiperight: "swipe",
      swipedown: "swipe",
      swipeleft: "swipe",
      swipeend: "swipe",
      tap2: "tap",
    },
    function (e, srcE) {
      $.event.special[e] = {
        setup: function () {
          $(this).on(srcE, $.noop);
        },
      };
    }
  );
})(jQuery);

jQuery(document).ready(function ($) {
	
  const container = document.querySelector('.mobile-nav-inner');
	const scrollEl = document.querySelector('.mobile-nav-section'); // the actual scrollable element

	let startY = 0;
	let isTouching = false;

	const MAX_STRETCH = 32;
	const STRETCH_FACTOR = 0.6;

	// Main stretch code — beautified
	scrollEl.addEventListener('touchstart', function(e) {
		startY = e.touches[0].clientY;
		isTouching = true;
	});

	scrollEl.addEventListener('touchmove', function(e) {
		if (!isTouching) return;

		const currentY = e.touches[0].clientY;
		const diff = currentY - startY;

		const atTop = scrollEl.scrollTop <= 0;
		const atBottom = Math.ceil(scrollEl.scrollTop) >= scrollEl.scrollHeight - scrollEl.clientHeight;

		if ((diff > 0 && atTop) || (diff < 0 && atBottom)) {
			e.preventDefault();

			let stretch = diff * STRETCH_FACTOR;
			stretch = Math.max(Math.min(stretch, MAX_STRETCH), -MAX_STRETCH);

			const scale = 1 - Math.abs(stretch) / 1500; // nice subtle zoom effect

			container.style.transform = `translateY(${stretch}px) scale(${scale})`;
		}
	});

	scrollEl.addEventListener('touchend', function() {
		isTouching = false;

		container.style.transition = 'transform 0.28s cubic-bezier(.25,.8,.25,1)';
		container.style.transform = 'translateY(0) scale(1)';

		setTimeout(() => {
			container.style.transition = '';
		}, 300);
	});


	
  $("#buy_now_button").on("click", function (e) {
    $("#is_buy_now").val("1");
  });
	
  $("#main-mobile li, #categories li").each(function () {
    var nav = $(this);

    if ($(this).hasClass("menu-item-has-children")) {
      $('<span class="down-arrow"><i class="fa fa-chevron-right"></i></span>').appendTo(nav);
    }
  });
	
  // Make entire child category <li> clickable
  $(document).on("click", ".child-cats-wrapper li", function (e) {
    var $target = $(e.target);

    // Prevent double-trigger if clicking ON the <a> itself
    if ($target.is('a')) return;

    e.preventDefault();

    var $link = $(this).find("a");
    var linkHref = $link.attr("href");

    // If clicked on image
    if ($target.is('img')) {
        // Make the clicked image border blue
        $target.css("border", "2px solid #ff4800");

        // Make the link text red
        $link.css("color", "#ff4800");
    }

    // Navigate to link after 0.3s
    if (linkHref) {
        setTimeout(function() {
            window.location.href = linkHref;
        }, 300); // 300 milliseconds = 0.3 seconds
    }
  });


  $(document).on('click', 'ul.nav.fr.parent, .imp-links-menu .menu-item', function(e) {

        // Do nothing if has children
        if ($(this).hasClass('has-child-cats')) return;

        // Prevent multiple rapid clicks
        if ($(this).hasClass('clicked')) return;
        $(this).addClass('clicked');

        // CASE 1: nav parent → apply to the li inside it
		if ($(this).is('ul.nav.fr.parent')) {

			var $li = $(this).find('li'); // your parent li

			$li.css({
				'background-color': '#ecffec',
				'border': '2px solid #66ad66'
			});

		} 
		// CASE 2: imp link menu → apply to itself
		else if ($(this).is('.imp-links-menu .menu-item')) {

			$(this).css({
				'background-color': '#ecffec',
				'border': '2px solid #66ad66'
			});
		}

        // Navigate after short delay so user sees the color change
        var link = $(this).find('a:first').attr('href');
        if (link) {
            setTimeout(function() {
                window.location.href = link;
            }, 150); // 150ms delay
        }
  });
  
  var menuContainer = $('.mobile-nav-section');

    // Hide all submenus initially
    menuContainer.find('.child-cats-wrapper').hide();

    // Click event on parent LI
    $(document).on("click", ".nav.fr.parent.has-child-cats", function(e) {

        var target = $(e.target);

		if (target.closest('.child-cats-wrapper').length) {
       	 return; // allow normal navigation
    	}
		
        // Ignore clicks on links inside the parent LI
        if (target.is('a')) return;

        e.preventDefault();
        e.stopPropagation();

        var parentLi = $(this);
        var submenu = parentLi.children('.child-cats-wrapper');

        // Close all other submenus and remove active classes
        menuContainer.find('.child-cats-wrapper').not(submenu).slideUp(300);
        menuContainer.find('ul.nav.active-menu').not(parentLi).removeClass('active-menu');

        // Toggle clicked submenu
        if (submenu.is(':visible')) {
            submenu.slideUp(300);
            parentLi.removeClass('active-menu');
        } else {
            submenu.slideDown(300, function() {
                parentLi.addClass('active-menu');

                // Scroll into view
                var targetTop = parentLi.offset().top - menuContainer.offset().top + menuContainer.scrollTop();
                if (targetTop < 0) targetTop = 0;

                menuContainer.stop(true, true).animate({ scrollTop: targetTop }, 400);
            });
        }

    });

//   $(document).on("click", ".mobile-menu-tabs li", function () {
//     $(this).addClass("active").siblings().removeClass("active");
//     var target = $(this).data("toggle");
//     $("#" + target)
//       .show()
//       .siblings()
//       .hide();
//   });
  $(".nav-toggle-2>a").on("click", function (e) {
    e.preventDefault();
    $(".mobile-nav-section").toggleClass("slideIn");
    $("body").toggleClass("ov_hidden");
  });
  $(".menu-overlay").on("click", function (e) {
    e.preventDefault();
    $(".mobile-nav-section").removeClass("slideIn");
    $(".cart-side-panel-2").removeClass("right-slidein");
    $("body").removeClass("ov_hidden");
  });
  $("body").on("swipeleft", function (e) {
    e.preventDefault();
    $(".mobile-nav-section").removeClass("slideIn");
    $("body").removeClass("ov_hidden");
  });

  $(".bnd-checkout-total>a").on("click", function (e) {
    e.preventDefault();
  });
  $(".bnd-checkout-total").on("click", function (e) {
    e.stopPropagation();
    $(".cart-side-panel-2").toggleClass("right-slidein");
    $("html").toggleClass("ov_hidden");
  });

  $(".close-side-widget").on("click", function (e) {
    e.stopPropagation();
    $(".cart-side-panel-2").removeClass("right-slidein");
    $("html").removeClass("ov_hidden");
  });

  $(document).on('click','.ov_hidden body', function(e){

    if( $(e.target).closest(".cart-side-panel-2").length == 0 ) {
          e.stopPropagation();
          $(".cart-side-panel-2").removeClass("right-slidein");
          $("html").removeClass("ov_hidden");
    }

  } );

//   $(document).on("wc_fragments_refreshed", function (event) {
//     refresh_fragment();
//   });

					
  function refresh_fragment(is_cart_page = false) {
    $.ajax({
      url: dokan.ajaxurl,
      type: "POST",

      data: { action: "mini_cart_update" },
    }).done(function (res) {
      append_fragment_result(res, is_cart_page);
      $(".woocommerce-checkout-review-order, .cart-side-panel-2").unblock();
    });
	
  }

  function append_fragment_result(response, is_cart_page) {
    var obj = jQuery.parseJSON(response);
    $(".cart-side-panel-2 .widget_shopping_cart ").html(obj.mini_cart);
    $(".bnd-checkout-total #header-cart-count").html(obj.cart_quantity);
    $(".bnd-checkout-total .woocommerce-Price-amount").html(obj.cart_total);
    //$('.woocommerce-checkout-review-order').html(obj.checkout_oder_review);
    // $(".woocommerce-cart #main .entry  .woocommerce-cart-form tbody").html(obj.cart_content);
    // $(".woocommerce-cart #main .entry  .woocommerce-cart-form tbody tr:not(:last-child)").remove();
    // $(".woocommerce-cart #main .entry  .woocommerce-cart-form tbody").prepend(obj.cart_content);
    // $('.page page-id-7 .woocommerce-notices-wrapper').remove();
    // $('.page-id-7 .woocommerce-cart-form').remove();
    //$($(obj.cart_content)[2]).insertAfter('.page-id-7 .woocommerce-notices-wrapper');
    if(is_cart_page) {
		$('.page-id-7 .woocommerce').html(obj.cart_content);
	}
  }

  
//   refresh_fragment();

  // scroll to top when click on search button.
  $("#searchform .input-text").on("click", function (event) {
    event.preventDefault();
    if ($("body").width() <= 768) {
      $("html, body").animate({
        scrollTop: $("#searchform").offset().top - 20,
      });
    }
  });

  $(".ja_search_vendor").on("submit", function (event) {
    event.preventDefault();
    var url = $(this).attr("action");
    var search_text = $(this).find(".vendor-search").val();
    var redirect_url = url + "?s=" + search_text;
    window.location.href = redirect_url;
  });

 $(document).on("change", ".woocommerce-mini-cart-item.mini_cart_item .quantity > input, .jadeal-checkout-product-quantity", function (e) {
    var quantity = $(this).val();
    var cart_item_key = $(this).data("cart_item_key");
	var is_cart_page = $('.woocommerce-cart').length ? true : false;

    $.ajax({
      url: dokan.ajaxurl,
      type: "POST",
      data: {
        action: "ja_update_cart",
        quantity: quantity,
        cart_item_key: cart_item_key,
      },
      beforeSend: function () {
        //   $('.cart-side-panel-2.right-slidein').addClass('update-cart-loader');
        $(".woocommerce-checkout-review-order, .cart-side-panel-2").block({
          message: null,
          overlayCSS: {
            background: "#fff",
            opacity: 0.6,
          },
        });
      },
    }).done(function (res) {
      // $(".cart-side-panel-2.right-slidein").removeClass("update-cart-loader");
     	$(document.body).trigger("update_checkout");
		refresh_fragment();
//       $(".woocommerce-checkout-review-order, .cart-side-panel-2").unblock();
//      get_refreshed_fragments(is_cart_page);
	  //refreshCrossSells();
    });
  });
	

  $(document.body).on("update_checkout", function () {
    	//refresh_fragment();
     //refreshCrossSells();
  });
	
	
  $(document).on('updated_cart_totals', function() {
    // Run the refreshCrossSells function
    //refreshCrossSells();
  });

  $("form").keypress(function (e) {
    if (!$(".jadeal-checkout-product-quantity").is(":focus")) {
      return;
    }

    if (e.which == 13) {
      return false;
    }
  });

  $(document).on(
    'click',
    '.woocommerce-cart-form .ja-remove-cart-item, .woocommerce-mini-cart-item.mini_cart_item .remove, .woocommerce-checkout-review-order-table .ja-remove-cart-item, .wc-update-mini-cart',
    function (e) {
      e.preventDefault();
      var cart_item_key = $(this).data('cart_item_key');
      $.ajax({
        url: dokan.ajaxurl,
        type: 'POST',
        data: {
          cart_item_key: cart_item_key,
          action: 'ja_remove_cart_item',
        },
        beforeSend: function () {
          $('.woocommerce-cart #main .entry,  .cart-side-panel-2.right-slidein, .woocommerce-checkout-review-order').block({
            message: null,
            overlayCSS: {
              background: '#fff',
              opacity: 0.6,
            },
          });
        },
      }).done(function (res) {
//         append_fragment_result(res);
        //$('.cart-side-panel-2.right-slidein').unblock();
          $(document.body).trigger("update_checkout");
		  refresh_fragment();
// 		  $(".woocommerce-checkout-review-order, .cart-side-panel-2").unblock();
		// console.log('reached');
		// refreshCrossSells();
		//$('.woocommerce-cart #main .entry,  .cart-side-panel-2.right-slidein, .woocommerce-checkout-review-order').unblock();
      });
    }
  );
 function refreshCrossSells() {
        $.ajax({
            url: wc_add_to_cart_params.ajax_url,
            type: 'POST',
            data: {
                action: 'refresh_cross_sells'
            },
            success: function(response) {
                $('#cross-sell-products-section').html(response);

                // Check if there are any li elements left in the cross-sells section
                if ($('#cross-sell-products-section .products li').length === 0) {
                    // Hide the cross-sells section if no products are left
                    $('#cross-sell-products-section').hide();
					$('.after-cart-heading').hide();
                } else {
                    $('#cross-sell-products-section').show();
					
                }
            }
        });
    }
//     if (jadeals.is_product != 1 ){
//       $(".product-cat-stack-dokan li.has-children").on("click", "> a span.caret-icon", function (e) {
//         e.preventDefault();
//         var self = $(this),
//           liHasChildren = self.closest("li.has-children");

//         if (!liHasChildren.find("> ul.children").is(":visible")) {
//           self.find("i.fa").addClass("fa-rotate-90");
//           if (liHasChildren.find("> ul.children").hasClass("level-0")) {
//             self.closest("a").css({ borderBottom: "none" });
//           }
//         }
//         liHasChildren.find("> ul.children").slideToggle("fast", function () {
//           if (!$(this).is(":visible")) {
//             self.find("i.fa").removeClass("fa-rotate-90");

//             if (liHasChildren.find("> ul.children").hasClass("level-0")) {
//               self.closest("a").css({ borderBottom: "1px solid #eee" });
//             }
//           }
//         });
//       });
//     }


});

(function ($) {
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > 220) {
      if (!$("#header").hasClass("scrolled")) {
        if ($(window).width() < 768) {
          $(".header_placeholder").css("height", $("#header").outerHeight(true) + "px");
        }
      }
      $("#header").addClass("scrolled");
    } else {
      $(".header_placeholder").css("height", "0px");
      $("#header").removeClass("scrolled");
    }
    if ($(this).scrollTop() > 220) {
      $("#header").addClass("scrollin");
    } else {
      $("#header").removeClass("scrollin");
    }
  });

  // Fix the gallery height issue.
  $(window).on('wc-product-gallery-after-init', function(e){
    $('.flex-viewport').css('height', '100%');
  });
})(jQuery);

//Mobile native share 
document.addEventListener("DOMContentLoaded", function(event) {
	const myLink = document.getElementById("native-share");

	if(myLink) {
		myLink.addEventListener("click", function (event) {
			if (navigator.share) {
				navigator.share({
					title: document.title,
					url: window.location.href
				}).then(function() {
					//
				}).catch(function(error) {
					//
				});
			} else {
			}
		});
	}
});

//Vendor homepage share popup
jQuery(document).ready(function($) {
	
	var Dokan_share = {
		modal: null,

		init : function(){
			// If the iziModal container div does not exists.
			if ( ! $('.dokan-share-store-modals').length ) {
				var $div = $('<div />').appendTo('body');
				$div.attr('class', 'dokan-share-store-modals');
			}

			this.init_share();
			$('.dokan-share-btn').on( 'click', this.showPopup );
		},

		init_share : function(){
			$(".dokan-share").jsSocials({
				showCount: false,
				showLabel: false,
				shares: ["whatsapp", "facebook", "twitter", "linkedin", "pinterest", "email"]
			});

			this.modal = $( '.dokan-share-store-modals' ).iziModal( {
				// width: 430,
				closeButton: true,
				appendTo: 'body',
				title: '',
				headerColor: window.dokan.modal_header_color
			} );
		},

		
		showPopup : function(){
			var copy_url = window.navigator.clipboard.writeText(window.location.href);
			var content = "        <div class=\"dokan-share-wrap dokan-izimodal-wraper\">\n            <div class=\"dokan-izimodal-close-btn\">\n                <button data-iziModal-close class=\"icon-close\">\n                    <i class=\"fa fa-times\" aria-hidden=\"true\"><\/i>\n                <\/button>\n            <\/div>\n            Share     <div class=\"dokan-share-container\">       <div class=\"dokan-share\">\n\n       <\/div>\n   <div class=\"share-copy\"><button class=\"copyButton\"><i class=\"fa fa-link\" aria-hidden=\"true\"><\/i><\/button><\/div>  <\/div> <\/div>\n        ";

			Dokan_share.modal.iziModal( 'setContent', content.trim() );
			Dokan_share.modal.iziModal( 'open' );

			Dokan_share.init_share();
		}
	}
	
	$(function() {
		Dokan_share.init();
	});	
});