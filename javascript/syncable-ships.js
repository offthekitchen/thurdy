// Sinking ships on the Syncable page.
// Change these three values to retune the motion:
var SINK_SPEED_PX_PER_SEC = 40;
var SINK_ROTATION_DEG = 28;
var RETURN_SECONDS = 0.8;

var TRIGGER_PX = 200;
var EDGE_PAD = 20;

(function () {
	var container = document.getElementById("home-page-container");
	var ships = Array.prototype.slice.call(document.querySelectorAll(".syncable-ship"));
	var checkQueued = false;
	var animating = false;

	if (!container || !ships.length) {
		return;
	}

	ships.forEach(function (ship) {
		ship._state = "resting";
		ship._hold = false;
		ship._y = 0;
		ship._rot = 0;
		ship._xFraction = Math.random();
		ship._spin = 1 + Math.random() * 7;
		placeHorizontal(ship);
		ship.addEventListener("click", onClick);
		ship.addEventListener("load", function () {
			placeHorizontal(ship);
			retarget(ship);
		});
	});

	window.addEventListener("scroll", requestCheck);
	window.addEventListener("resize", onResize);
	requestCheck();

	function onClick(event) {
		var ship = event.currentTarget;
		if (ship._state === "returning") {
			return;
		}
		if (ship._state === "resting") {
			startSink(ship);
			return;
		}
		startReturn(ship);
	}

	function onResize() {
		ships.forEach(function (ship) {
			placeHorizontal(ship);
			retarget(ship);
		});
		requestCheck();
	}

	function placeHorizontal(ship) {
		var band = ship.parentElement;
		var room = band.clientWidth - ship.offsetWidth - EDGE_PAD * 2;
		if (room <= 0) {
			ship.style.left = Math.max(0, (band.clientWidth - ship.offsetWidth) / 2) + "px";
			return;
		}
		ship.style.left = (EDGE_PAD + ship._xFraction * room) + "px";
	}

	function arrivalRotation(ship, targetY) {
		return ship._degPerPx * targetY;
	}

	function requestCheck() {
		if (checkQueued) {
			return;
		}
		checkQueued = true;
		window.requestAnimationFrame(function () {
			checkQueued = false;
			ships.forEach(checkShip);
		});
	}

	function ensureAnim() {
		if (animating) {
			return;
		}
		animating = true;
		window.requestAnimationFrame(step);
	}

	function anyMoving() {
		return ships.some(function (ship) {
			return ship._state === "sinking" || ship._state === "returning";
		});
	}

	function step(now) {
		ships.forEach(function (ship) {
			advance(ship, now);
		});
		if (anyMoving()) {
			window.requestAnimationFrame(step);
			return;
		}
		animating = false;
	}

	function checkShip(ship) {
		if (ship._state !== "resting") {
			return;
		}
		var top = restingTop(ship);
		if (ship._hold) {
			if (top > TRIGGER_PX) {
				ship._hold = false;
			}
			return;
		}
		if (top <= TRIGGER_PX) {
			startSink(ship);
		}
	}

	function startSink(ship) {
		var targetY = sinkTarget(ship);
		ship._degPerPx = (SINK_ROTATION_DEG * ship._spin) / Math.max(targetY, 1);
		ship._state = "sinking";
		ship._hold = false;
		ship.classList.add("is-away");
		var remaining = Math.max(0, targetY - ship._y);
		beginMove(ship, {
			toY: targetY,
			toRot: arrivalRotation(ship, targetY),
			seconds: remaining / SINK_SPEED_PX_PER_SEC,
			ease: false
		});
	}

	function startReturn(ship) {
		ship._state = "returning";
		beginMove(ship, {
			toY: 0,
			toRot: 0,
			seconds: RETURN_SECONDS,
			ease: true
		});
	}

	function beginMove(ship, move) {
		ship._anim = {
			start: performance.now(),
			duration: Math.max(move.seconds, 0) * 1000,
			fromY: ship._y,
			fromRot: ship._rot,
			toY: move.toY,
			toRot: move.toRot,
			ease: move.ease
		};
		if (ship._anim.duration === 0) {
			finishMove(ship);
			return;
		}
		ensureAnim();
	}

	function advance(ship, now) {
		var anim = ship._anim;
		if (!anim || (ship._state !== "sinking" && ship._state !== "returning")) {
			return;
		}
		var t = anim.duration === 0 ? 1 : (now - anim.start) / anim.duration;
		if (t >= 1) {
			finishMove(ship);
			return;
		}
		var p = anim.ease ? easeOut(t) : t;
		applyPose(ship, anim.fromY + (anim.toY - anim.fromY) * p, anim.fromRot + (anim.toRot - anim.fromRot) * p);
	}

	function finishMove(ship) {
		var anim = ship._anim;
		if (anim) {
			applyPose(ship, anim.toY, anim.toRot);
		}
		ship._anim = null;
		if (ship._state === "sinking") {
			ship._state = "sunk";
			return;
		}
		if (ship._state === "returning") {
			applyPose(ship, 0, 0);
			ship._state = "resting";
			ship._hold = true;
			ship.classList.remove("is-away");
			checkShip(ship);
		}
	}

	function retarget(ship) {
		if (ship._state !== "sinking" && ship._state !== "sunk") {
			return;
		}
		var targetY = sinkTarget(ship);
		if (ship._state === "sunk" || ship._y >= targetY) {
			ship._anim = null;
			ship._state = "sunk";
			applyPose(ship, targetY, ship._rot);
			return;
		}
		var remaining = targetY - ship._y;
		ship._anim = {
			start: performance.now(),
			duration: (remaining / SINK_SPEED_PX_PER_SEC) * 1000,
			fromY: ship._y,
			fromRot: ship._rot,
			toY: targetY,
			toRot: arrivalRotation(ship, targetY),
			ease: false
		};
		ensureAnim();
	}

	function applyPose(ship, y, rot) {
		ship._y = y;
		ship._rot = rot;
		ship.style.transform = "translateY(" + y + "px) rotate(" + rot + "deg)";
	}

	function sinkTarget(ship) {
		var shipBottom = documentTop(ship) + ship.offsetHeight;
		var pageBottom = documentTop(container) + container.offsetHeight;
		return Math.max(0, pageBottom - shipBottom);
	}

	function restingTop(ship) {
		return documentTop(ship) - window.pageYOffset;
	}

	function documentTop(el) {
		var top = 0;
		var node = el;
		while (node) {
			top += node.offsetTop;
			node = node.offsetParent;
		}
		return top;
	}

	function easeOut(t) {
		return 1 - Math.pow(1 - t, 3);
	}
})();
