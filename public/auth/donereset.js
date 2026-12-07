document.addEventListener("DOMContentLoaded", () => {
  const iconContainer = document.querySelector(".iconH");
  const icon = document.querySelector(".fa-unlock-keyhole");
  if (!iconContainer || !icon) return;

  // 1. Initial State & Entry Animation (No exit timeout)
  iconContainer.style.opacity = "0";
  iconContainer.style.transform = "scale(0) rotate(-180deg)";
  iconContainer.style.transition = "all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1)";

  // Trigger entry and effects permanently
  setTimeout(() => {
    iconContainer.style.opacity = "1";
    iconContainer.style.transform = "scale(1) rotate(0deg)";
    createBubbles(iconContainer);
    startBorderGlowEffect(iconContainer, icon);
  }, 300);
});

// Function to generate random colorful bubbles that burst outwards
function createBubbles(container) {
  const colors = ["#FF5733", "#33FF57", "#3357FF", "#F3FF33", "#FF33F3", "#00FFFF", "#40f54f", "#dc2626"];
  const bubbleCount = 20;

  for (let i = 0; i < bubbleCount; i++) {
    const bubble = document.createElement("span");
    const size = Math.random() * 12 + 20; 
    const color = colors[Math.floor(Math.random() * colors.length)];
    
    const angle = Math.random() * Math.PI * 2;
    const distance = Math.random() * 60 + 40; 
    const targetX = Math.cos(angle) * distance;
    const targetY = Math.sin(angle) * distance;

    Object.assign(bubble.style, {
      position: "absolute",
      width: `${size}px`,
      height: `${size}px`,
      backgroundColor: color,
      borderRadius: "50%",
      top: "50%",
      left: "50%",
      transform: "translate(-50%, -50%) scale(0)",
      pointerEvents: "none",
      opacity: "0.9",
      boxShadow: `0 0 10px ${color}`,
      transition: "all 1s cubic-bezier(0.1, 0.8, 0.3, 1)",
      zIndex: "10"
    });

    container.appendChild(bubble);

    setTimeout(() => {
      bubble.style.transform = `translate(calc(-50% + ${targetX}px), calc(-50% + ${targetY}px)) scale(1)`;
    }, 20);

    setTimeout(() => {
      bubble.style.opacity = "1";
      bubble.style.transform += " scale(0)";
    }, 500);

    setTimeout(() => bubble.remove(), 3000);
  }
}

// Function to add permanent rotating color glow to both icon and container border
function startBorderGlowEffect(container, icon) {
  // Inject keyframe animation styles into the document head
  if (!document.getElementById("glow-animation-style")) {
    const style = document.createElement("style");
    style.id = "glow-animation-style";
    style.innerHTML = `
      /* Keyframes to shift colors smoothly */
      @keyframes permanentGlow {
        0% { 
          text-shadow: 0 0 15px #ff0055, 0 0 25px #ff0055;
          border-color: #ff0055;
          box-shadow: 0 0 15px rgba(255, 0, 85, 0.5), inset 0 0 10px rgba(255, 0, 85, 0.3);
        }
        33% { 
          text-shadow: 0 0 15px #00ffcc, 0 0 25px #00ffcc;
          border-color: #00ffcc;
          box-shadow: 0 0 15px rgba(0, 255, 204, 0.5), inset 0 0 10px rgba(0, 255, 204, 0.3);
        }
        66% { 
          text-shadow: 0 0 15px #9900ff, 0 0 25px #9900ff;
          border-color: #9900ff;
          box-shadow: 0 0 15px rgba(153, 0, 255, 0.5), inset 0 0 10px rgba(153, 0, 255, 0.3);
        }
        100% { 
          text-shadow: 0 0 15px #ff0055, 0 0 25px #ff0055;
          border-color: #ff0055;
          box-shadow: 0 0 15px rgba(255, 0, 85, 0.5), inset 0 0 10px rgba(255, 0, 85, 0.3);
        }
      }
    `;
    document.head.appendChild(style);
  }

  // Apply the continuous glow animation to both the container border and the icon text
  container.style.border = "3px solid #ff0055"; 
  container.style.borderRadius = "50%"; // Keeps the glowing border perfectly circular
  container.style.padding = "15px"; // Adds space between icon and glowing border
  container.style.animation = "permanentGlow 4s linear infinite";
  icon.style.animation = "permanentGlow 4s linear infinite";
}
