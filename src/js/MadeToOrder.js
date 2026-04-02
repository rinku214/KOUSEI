// ===========================================
// オーダーメイドページ - メインスクリプト
// ===========================================
const modelViewer = document.querySelector("#knife-viewer");

// ==================
// 状態管理（カート連携用）
// ==================
const orderState = {
  engraving: "",
  font: "mincho",
  engravingColor: "silver",
  engravingPosition: "blade",
  bladeFinish: "",
  handleMaterial: "",
};

window.orderState = orderState;

// ==================
// 仕様パネルの表示マッピング
// ==================
const specLabels = {
  engraving: "刻印",
  engravingColor: "刻印色",
  font: "フォント",
  engravingPosition: "刻印位置",
  bladeFinish: "刀身仕上げ",
  handleMaterial: "柄の色",
};

const specDisplayValues = {
  engravingColor: {
    silver: "シルバー",
    gold: "ゴールド",
    black: "ブラック",
    white: "ホワイト",
  },
  font: { mincho: "和文書体", georgia: "欧文書体" },
  engravingPosition: { blade: "刀身", handle: "柄" },
  bladeFinish: {
    Kurouti: "黒打ち仕上げ",
    Nashiji: "梨地仕上げ",
    Kyoumen: "鏡面仕上げ",
  },
  handleMaterial: {
    Ebony: "黒檀",
    Rosewood: "紫檀",
    Pacherwood: "パッカウッド",
    Walnut: "ウォールナット",
    Maple: "メープル",
    Cherry: "チェリー",
  },
};

function updateSpecPanel() {
  document.querySelectorAll(".p-MadeToOrder__specification").forEach((el) => {
    const titleEl = el.querySelector(".p-MadeToOrder__specification-title");
    const valueEl = el.querySelector(".p-MadeToOrder__specification-text");
    if (!titleEl || !valueEl) return;

    const key = Object.keys(specLabels).find(
      (k) => specLabels[k] === titleEl.textContent.trim(),
    );
    if (!key) return;

    if (key === "engraving") {
      const val = orderState.engraving;
      valueEl.textContent = val || "未設定";
      valueEl.classList.toggle(
        "p-MadeToOrder__specification-text--selected",
        !val,
      );
    } else {
      const displayMap = specDisplayValues[key];
      valueEl.textContent = displayMap
        ? displayMap[orderState[key]] || "未設定"
        : orderState[key] || "未設定";
    }

    // 色クラスの付け替え（--colorBoxがついている要素のみ）
    if (
      valueEl.classList.contains("p-MadeToOrder__specification-text--colorBox")
    ) {
      // 既存の色クラスを全部削除
      [...valueEl.classList].forEach((c) => {
        if (c.startsWith("p-MadeToOrder__specification-text--colorBox--")) {
          valueEl.classList.remove(c);
        }
      });

      // 現在の色クラスを追加
      if (key === "engravingColor" && orderState.engravingColor) {
        valueEl.classList.add(
          `p-MadeToOrder__specification-text--colorBox--${orderState.engravingColor}`,
        );
      } else if (key === "handleMaterial" && orderState.handleMaterial) {
        valueEl.classList.add(
          `p-MadeToOrder__specification-text--colorBox--${orderState.handleMaterial}`,
        );
      }
    }
  });
}

// ==================
// 3Dモデル管理
// ==================
let currentBladeKey = "";
let currentHandleKey = "";
const nodeMap = new Map();

// ---------------------
// nodeMapの下に追加
let internalTextureClass = null;

function initModelViewer() {
  const scene = getThreeScene(modelViewer);
  if (!scene) {
    return;
  }

  scene.traverse((obj) => {
    if (obj.name) nodeMap.set(obj.name, obj);
  });

  // TextureClassをrendererから取得
  let rendererObj = null;
  let proto = Object.getPrototypeOf(modelViewer);
  while (proto) {
    for (const sym of Object.getOwnPropertySymbols(proto)) {
      if (sym.toString() === "Symbol(renderer)") {
        rendererObj = modelViewer[sym];
        break;
      }
    }
    if (rendererObj) break;
    proto = Object.getPrototypeOf(proto);
  }

  rendererObj?.textureUtils?.generatedEnvironmentMap?.then((envMap) => {
    internalTextureClass = envMap?.constructor ?? null;
  });

  updateVisibility(currentBladeKey, currentHandleKey);
  setInitialActiveStates();
}
// ---------------

function getThreeScene(mv) {
  let proto = Object.getPrototypeOf(mv);
  while (proto) {
    for (const sym of Object.getOwnPropertySymbols(proto)) {
      if (sym.toString() === "Symbol(renderer)") {
        const renderer = mv[sym];
        return renderer?.scenes?.values().next().value ?? null;
      }
    }
    proto = Object.getPrototypeOf(proto);
  }
  return null;
}

function forceRedraw() {
  const exp = modelViewer.exposure;
  modelViewer.exposure = exp + 0.0001;
  requestAnimationFrame(() => {
    modelViewer.exposure = exp;
  });
}

function updateVisibility(bladeKey, handleKey) {
  const hasEngraving = orderState.engraving.trim() !== "";

  nodeMap.forEach((obj, name) => {
    if (name.startsWith("Blade_")) {
      obj.visible =
        bladeKey === ""
          ? name === "Blade_Base"
          : name !== "Blade_Base" && name.includes(bladeKey);
    } else if (name.startsWith("Handle_")) {
      obj.visible =
        handleKey === ""
          ? name === "Handle_Base"
          : name !== "Handle_Base" && name.includes(handleKey);
    } else if (name === "Engraving_Blade") {
      obj.visible = hasEngraving && orderState.engravingPosition === "blade";
    } else if (name === "Engraving_Handle") {
      obj.visible = hasEngraving && orderState.engravingPosition === "handle";
    }
  });

  forceRedraw();
}

if (modelViewer) {
  if (modelViewer.loaded) {
    setTimeout(initModelViewer, 300);
  } else {
    modelViewer.addEventListener("load", () => {
      setTimeout(initModelViewer, 300);
    });
  }
} else {
  console.error("Knife viewer not found. Skipping 3D initialization.");
}

// ==================
// 刻印テクスチャ適用
// ==================
const ENGRAVING_MAT_NAMES = {
  blade: "マテリアル.003",
  handle: "Engraving_Handle",
};

const ENGRAVING_COLOR_MAP = {
  silver: "#626262",
  gold: "#b88d00",
  black: "#000000",
  white: "#ffffff",
};

const ENGRAVING_FONT_MAP = {
  mincho: '"Shippori Mincho", serif',
  georgia: "Georgia, serif",
};

function applyEngravingTexture() {
  const text = orderState.engraving.trim();
  const fontFamily = ENGRAVING_FONT_MAP[orderState.font];

  // フォント読み込み完了を待ってから描画
  document.fonts.load(`bold 80px ${fontFamily}`).then(() => {
    const position = orderState.engravingPosition;
    const meshName =
      position === "blade" ? "Engraving_Blade" : "Engraving_Handle";
    const mesh = nodeMap.get(meshName);

    if (!mesh) return;

    if (!text) {
      mesh.material.map = null;
      mesh.material.needsUpdate = true;
      forceRedraw();
      return;
    }

    if (!internalTextureClass) return;

    const fontSize = 80;
    const chars = text.split("");
    const canvas = document.createElement("canvas");
    canvas.width = 100;
    canvas.height = fontSize * chars.length + 40;
    const ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.font = `bold ${fontSize}px ${fontFamily}`;
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillStyle = ENGRAVING_COLOR_MAP[orderState.engravingColor];

    chars.forEach((char, i) => {
      ctx.fillText(char, canvas.width / 2, fontSize * i + fontSize / 2 + 20);
    });

    const texture = new internalTextureClass();
    texture.image = canvas;
    texture.needsUpdate = true;
    mesh.material.map = texture;
    mesh.material.transparent = true;
    mesh.material.needsUpdate = true;
    forceRedraw();
  });
}
// ==================
// ZoomUpボタン
// ==================
// カメラ値はモデルのサイズに合わせて調整が必要
const ZOOM_TARGETS = {
  All: { orbit: "0deg 0deg 100000m", target: "0m 0m 0m" },
  Blade: { orbit: "45deg 0deg 0.2m", target: "0m 0.1m 0.2m" },
  Handle: { orbit: "90deg 0deg 0.1m", target: "0m -0.1m -0.2m" },
  Engraving: { orbit: "65deg 0deg 0.1m", target: "0m 0m 0m" },
};

function updateZoomEngravingState() {
  const btn = document.querySelector(
    ".p-MadeToOrder__preview-zoomUp--Engraving",
  );
  if (!btn) return;
  const hasText = orderState.engraving.trim() !== "";
  btn.disabled = !hasText;
  btn.classList.toggle("is-disabled", !hasText);
}

document.querySelectorAll(".p-MadeToOrder__preview-zoomUp").forEach((btn) => {
  const type = ["All", "Blade", "Handle", "Engraving"].find((t) =>
    btn.classList.contains(`p-MadeToOrder__preview-zoomUp--${t}`),
  );
  if (!type) return;

  btn.addEventListener("click", () => {
    if (btn.disabled) return;

    document
      .querySelectorAll(".p-MadeToOrder__preview-zoomUp")
      .forEach((b) => b.classList.remove("is-active"));
    btn.classList.add("is-active");

    const target = ZOOM_TARGETS[type];
    if (target) {
      modelViewer.cameraOrbit = target.orbit;
      modelViewer.cameraTarget = target.target;
    }
  });
});

// ==================
// 刻印テキスト入力
// ==================
const engravingInput = document.querySelector(".p-MadeToOrder__option-text");
const engravingCounter = document.querySelector(
  ".p-MadeToOrder__option-text-counter",
);
const MAX_ENGRAVING = 5;

// 日本語入力の「変換中」かどうかを管理するフラグ
let isComposing = false;

if (engravingInput) {
  // 変換開始
  engravingInput.addEventListener("compositionstart", () => {
    isComposing = true;
  });

  // 変換終了（確定）
  engravingInput.addEventListener("compositionend", () => {
    isComposing = false;
    // 確定した瞬間に、改めて制限処理を走らせる
    handleInput();
  });

  // 入力時の処理
  engravingInput.addEventListener("input", () => {
    // 変換中の場合は、ここでは何もしない（制限をかけない）
    if (isComposing) return;

    handleInput();
  });
}

// 共通の制限処理
function handleInput() {
  // 確定した文字が制限を超えていたらカット
  if (engravingInput.value.length > MAX_ENGRAVING) {
    engravingInput.value = engravingInput.value.slice(0, MAX_ENGRAVING);
  }

  // 以下は元の処理
  orderState.engraving = engravingInput.value;

  if (engravingCounter) {
    engravingCounter.textContent = `${engravingInput.value.length} / ${MAX_ENGRAVING} 文字`;
  }

  updateSpecPanel();
  updateZoomEngravingState();
  updateVisibility(currentBladeKey, currentHandleKey);
  applyEngravingTexture();
}

// ==================
// フォント選択
// ==================
document.querySelectorAll(".p-MadeToOrder__option-font").forEach((btn) => {
  btn.addEventListener("click", () => {
    document
      .querySelectorAll(".p-MadeToOrder__option-font")
      .forEach((b) => b.classList.remove("is-active"));
    btn.classList.add("is-active");
    orderState.font = btn.classList.contains(
      "p-MadeToOrder__option-font--mincho",
    )
      ? "mincho"
      : "georgia";
    updateSpecPanel();
    applyEngravingTexture();
  });
});

// ==================
// 刻印の色選択
// ==================
document.querySelectorAll(".p-MadeToOrder__option-color").forEach((btn) => {
  btn.addEventListener("click", () => {
    document
      .querySelectorAll(".p-MadeToOrder__option-color")
      .forEach((b) => b.classList.remove("is-active"));
    btn.classList.add("is-active");
    const colorClass = [...btn.classList].find((c) =>
      c.startsWith("p-MadeToOrder__option-color--"),
    );
    orderState.engravingColor = colorClass?.split("--")[1] || "silver";
    updateSpecPanel();
    applyEngravingTexture();
  });
});

// ==================
// 刻印位置選択
// ==================
document.querySelectorAll(".p-MadeToOrder__option-position").forEach((btn) => {
  btn.addEventListener("click", () => {
    document
      .querySelectorAll(".p-MadeToOrder__option-position")
      .forEach((b) => b.classList.remove("is-active"));
    btn.classList.add("is-active");
    orderState.engravingPosition =
      btn.textContent.trim() === "刀身" ? "blade" : "handle";
    updateSpecPanel();
    updateVisibility(currentBladeKey, currentHandleKey);
    applyEngravingTexture();
  });
});

// ==================
// 刀身仕上げ・柄の色（PHP側のonclickから呼ばれる）
// ==================
function changePart(type, targetName, btn) {
  btn.parentElement
    .querySelectorAll("button")
    .forEach((b) => b.classList.remove("is-active"));
  btn.classList.add("is-active");

  const key = targetName.split("_")[1];
  if (type === "blade") {
    currentBladeKey = key;
    orderState.bladeFinish = key;
  } else if (type === "handle") {
    currentHandleKey = key;
    orderState.handleMaterial = key;
  }

  updateSpecPanel();
  updateVisibility(currentBladeKey, currentHandleKey);
}

// ==================
// 初期アクティブ状態を設定
// ==================
function setInitialActiveStates() {
  document
    .querySelector(".p-MadeToOrder__option-font--mincho")
    ?.classList.add("is-active");
  document
    .querySelector(".p-MadeToOrder__option-color--silver")
    ?.classList.add("is-active");
  document
    .querySelector(".p-MadeToOrder__option-position")
    ?.classList.add("is-active");
  document
    .querySelector(".p-MadeToOrder__preview-zoomUp--All")
    ?.classList.add("is-active");

  updateZoomEngravingState();
  updateSpecPanel();
}

// // ==================
// // カートに追加
// // ==================
// const cartBtn = document.querySelector(".p-MadeToOrder__specification-cartBtn");
// if (cartBtn) {
//   cartBtn.addEventListener("click", () => {
//     // カート機能実装時にここを使う
//     const cartData = { ...orderState };
//     console.log("カートデータ:", JSON.stringify(cartData, null, 2));
//     // 例: localStorage.setItem("cart", JSON.stringify([cartData]));
//     // 例: fetch("/wp-json/cart/add", { method: "POST", body: JSON.stringify(cartData) });
//   });
// }

// ==================
// 3Dプレビュースクロール監視
// ==================
// 監視対象: 追加した目印
const trigger = document.querySelector("#js-viewer-trigger");
const knifeViewer = document.querySelector("#knife-viewer");

const observerOptions = {
  root: null,
  // header分(80px)画面から上にはみ出したら反応するように設定
  // これにより、目印が上端から80px消えた瞬間に小窓化する
  rootMargin: "180px 0px 0px 0px",
  threshold: 0,
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (window.innerWidth <= 1024) {
      // 目印が(ヘッダー位置より)上に消えたら entry.isIntersecting は false になる
      if (!entry.isIntersecting) {
        knifeViewer.classList.add("is-pip");
      } else {
        knifeViewer.classList.remove("is-pip");
      }
    }
  });
}, observerOptions);

observer.observe(trigger);
