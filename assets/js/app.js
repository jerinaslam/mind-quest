$(document).ready(function () {
  if ($("#moodHistory").length || $("#gratitudeList").length) {
    loadDashboardData();
  }

  // Mood + Menstrual Cycle Phase ("Is it okay to feel like that?" tailored to selected mood & phase)
  const moodPhaseResponses = {
    Menstrual: {
      Sad: "Feeling <strong>Sad</strong> during the <strong>Menstrual (period)</strong> phase is very common as hormone levels drop and your body works through bleeding. <em>Is it okay?</em> Yes, mild sadness or emotional heaviness is often relatable here—rest gently and reach out for support if it feels heavy.",
      Happy: "Feeling <strong>Happy</strong> during your <strong>Menstrual</strong> phase is completely okay too! Everyone responds differently, and relief from pre-period tension or a good day can still bring a bright mood.",
      Anxious: "Feeling <strong>Anxious</strong> during your <strong>Menstrual</strong> phase can happen due to physical fatigue, cramps, or hormone shifts. <em>Is it okay?</em> Mild unease can be relatable, though persistent anxiety deserves care.",
      Calm: "Feeling <strong>Calm</strong> during your <strong>Menstrual</strong> phase is totally natural—especially if taking a quiet break or slowing down helps you feel settled.",
      Stressed: "Feeling <strong>Stressed</strong> during your <strong>Menstrual</strong> phase is relatable when physical discomfort or low energy collides with daily tasks. Be gentle with your pace today."
    },
    Follicular: {
      Sad: "Feeling <strong>Sad</strong> during the <strong>Follicular</strong> phase can still happen from everyday life, stress, or fatigue, even though energy often rises after a period. Your feelings are valid.",
      Happy: "Feeling <strong>Happy</strong> during the <strong>Follicular</strong> phase is very relatable—as estrogen rises after bleeding ends, many people feel lighter, clearer, and more upbeat.",
      Anxious: "Feeling <strong>Anxious</strong> in the <strong>Follicular</strong> phase is okay to experience when facing pressure, caffeine, or lack of sleep, even if this stage often feels more energetic.",
      Calm: "Feeling <strong>Calm</strong> during the <strong>Follicular</strong> phase is common as mental clarity and steadiness gradually return.",
      Stressed: "Feeling <strong>Stressed</strong> during the <strong>Follicular</strong> phase happens when workload or personal demands pile up, regardless of cycle stage."
    },
    Ovulation: {
      Sad: "Feeling <strong>Sad</strong> around <strong>Ovulation</strong> is okay to feel—even when mid-cycle hormones often bring higher energy for many, personal stressors or emotional sensitivity can still trigger low mood.",
      Happy: "Feeling <strong>Happy</strong> around <strong>Ovulation</strong> is very relatable—many people feel more social, confident, or energetic during mid-cycle shifts.",
      Anxious: "Feeling <strong>Anxious</strong> around <strong>Ovulation</strong> can happen when hormonal shifts, bodily sensations, or everyday stress make you feel on edge. It is valid to notice it.",
      Calm: "Feeling <strong>Calm</strong> around <strong>Ovulation</strong> is common when your energy and mood feel balanced.",
      Stressed: "Feeling <strong>Stressed</strong> around <strong>Ovulation</strong> is relatable if busy schedules or heightened sensitivity feel like a lot to juggle."
    },
    Luteal: {
      Sad: "Feeling <strong>Sad</strong> in the <strong>Luteal (pre-period / PMS)</strong> phase is very common and relatable because shifting progesterone and estrogen before a period can lower mood.",
      Happy: "Feeling <strong>Happy</strong> in the <strong>Luteal</strong> phase is completely okay! Not everyone gets low mood before a period, and positive moments are always welcome.",
      Anxious: "Feeling <strong>Anxious</strong> in the <strong>Luteal (PMS)</strong> phase is frequent—pre-period hormonal changes often bring extra worry, overthinking, or restlessness.",
      Calm: "Feeling <strong>Calm</strong> in the <strong>Luteal</strong> phase is great and completely normal, especially when you keep stress low and rest well.",
      Stressed: "Feeling <strong>Stressed</strong> in the <strong>Luteal</strong> phase is very relatable—irritability, tiredness, and emotional sensitivity often make everyday stress feel sharper right before a period."
    },
    None: {
      Sad: "Feeling <strong>Sad</strong> is a natural human emotion that can come from tiredness, disappointment, or quiet reflection. Be kind to yourself today.",
      Happy: "Feeling <strong>Happy</strong> is wonderful—enjoy the moment and note what helped bring it.",
      Anxious: "Feeling <strong>Anxious</strong> is common when your mind anticipates pressure or uncertainty. Slow breathing can help steady your pace.",
      Calm: "Feeling <strong>Calm</strong> gives your mind room to breathe. Enjoy this steadier moment.",
      Stressed: "Feeling <strong>Stressed</strong> signals that your plate feels full right now. A short break or talking to someone can help."
    }
  };

  function updateCycleGuidance() {
    const mood = $("#moodSelect").val();
    const phase = $("#cycleSelect").val() || "None";

    if (!mood) {
      $("#cycleGuidanceBox").html(
        "<strong>How do you feel?</strong> Choose how you feel and your cycle phase to see if that feeling is common or relatable right now."
      );
      return;
    }

    const phaseMap = moodPhaseResponses[phase] || moodPhaseResponses.None;
    const msg = phaseMap[mood] || moodPhaseResponses.None[mood];
    $("#cycleGuidanceBox").html(msg);
  }

  $("#moodSelect, #cycleSelect").on("change", updateCycleGuidance);
  updateCycleGuidance();

  // Save Mood
  $("#moodForm").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
      url: "api/save_mood.php",
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function (res) {
        $("#moodStatus").text(res.message || "Mood saved!");
        $("#moodForm")[0].reset();
        updateCycleGuidance();
        loadDashboardData();
      },
      error: function () {
        $("#moodStatus").text("Could not save mood.");
      }
    });
  });

  // Save Gratitude
  $("#gratitudeForm").on("submit", function (e) {
    e.preventDefault();
    $.ajax({
      url: "api/save_gratitude.php",
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function (res) {
        $("#gratitudeStatus").text(res.message || "Gratitude saved!");
        $("#gratitudeForm")[0].reset();
        loadDashboardData();
      },
      error: function () {
        $("#gratitudeStatus").text("Could not save gratitude.");
      }
    });
  });

  // Mind Check Quiz (6 Questions + Medicine Context)
  $("#quizForm").on("submit", function (e) {
    e.preventDefault();

    const val = (name) => parseInt($(`input[name='${name}']:checked`).val() || "0", 10);
    const score = val("q1") + val("q2") + val("q3") + val("q4") + val("q5") + val("q6");
    const medCat = $("#medicineCategory").val();
    const medName = ($("#medicineNameInput").val() || "").trim();
    const medLabel = medName ? ` (${medName})` : "";

    let stressLabel = "Balanced & Calm";
    let baseNote = "Your stress score looks relatively calm right now.";
    if (score >= 8) {
      stressLabel = "High Stress / Strain";
      baseNote = "You are showing higher strain across several items. Consider resting and consulting a specialist.";
    } else if (score >= 4) {
      stressLabel = "Moderate Stress";
      baseNote = "You are carrying moderate daily pressure. A short break and calm routine may help.";
    }

    let medNote = "";
    if (medCat === "none") {
      medNote = "<strong>Mental &amp; Medicine Context:</strong> No current medicine reported. Shifts in mood, sleep, or energy can still come from stress, fatigue, hormones, or everyday life.";
    } else if (medCat === "mental") {
      medNote = `<strong>Mental &amp; Medicine Context${medLabel}:</strong> When taking mental health medicine, feeling off, tired, emotionally shifting, or adjusting can happen—especially when starting or changing doses. Feeling like that can be part of treatment or adjustment, so share how you feel with your prescribing doctor or psychiatrist.`;
    } else if (medCat === "physical") {
      medNote = `<strong>Mental &amp; Medicine Context${medLabel}:</strong> Physical medicines—and the underlying illness, pain, sleep disruption, or hormonal change—can affect how your mind feels. Feeling mentally drained or uneasy can sometimes relate to physical recovery or medicine effects; check with your doctor if it persists.`;
    } else {
      medNote = `<strong>Mental &amp; Medicine Context${medLabel}:</strong> Taking both physical and mental health medicines adds multiple factors to your body and mind. A specialist can help clarify whether your feelings reflect normal adjustment, illness/stress, or medication effects.`;
    }

    $("#quizResult").html(`
      <strong>Result: ${stressLabel} (Score: ${score}/12)</strong><br>
      ${baseNote}<br><br>
      ${medNote}
    `);

    $.post("api/save_quiz.php", {
      score: score,
      label: stressLabel,
      medicine_category: medCat,
      medicine_name: medName
    });
  });

  // Separate Topic Self-Check (10 Questions Each: ADHD, OCD, Anxiety, Depression)
  const topicData = {
    adhd: {
      title: "ADHD Self-Reflection (10 Questions)",
      questions: [
        "1. Do you frequently lose focus while reading, studying, or listening?",
        "2. Do you get easily pulled away by sounds, notifications, or random thoughts?",
        "3. Do you start tasks with energy but struggle to finish them?",
        "4. Do you misplace everyday items like phones, keys, or notes often?",
        "5. Do you feel inner restlessness or trouble sitting still when expected?",
        "6. Do you interrupt or blurt things out before others finish speaking?",
        "7. Do you put off tasks until the very last minute even when they matter?",
        "8. Do you have trouble organizing steps for multi-part work or assignments?",
        "9. Do you feel mentally hurried or impatient when things move slowly?",
        "10. Do these attention or restlessness patterns get in the way of daily life?"
      ],
      highText: "Several ADHD-related attention or restlessness patterns appeared frequently. This is only for self-awareness at home—consider speaking with a qualified mental health specialist if it affects your daily routine."
    },
    ocd: {
      title: "OCD Self-Reflection (10 Questions)",
      questions: [
        "1. Do unwanted, intrusive thoughts pop into your mind against your wish?",
        "2. Do those thoughts cause anxiety, disgust, or discomfort?",
        "3. Do you feel strong urges to repeat an action until it feels 'just right'?",
        "4. Do you repeatedly check locks, switches, messages, or tasks for certainty?",
        "5. Do you mentally review past actions or conversations over and over to feel safe?",
        "6. Do you avoid certain places, objects, or topics to prevent triggering thoughts?",
        "7. Do you spend noticeable time each day on repetitive thoughts or routines?",
        "8. Do you know rationally that the worry is extreme, yet still feel pulled to act?",
        "9. Do you feel temporary relief right after repeating a check or ritual, followed by doubt?",
        "10. Do these thought-and-action loops disrupt your peace, time, or study/work?"
      ],
      highText: "Several OCD-related thought or checking patterns stood out. This is not a medical diagnosis—a psychiatrist or therapist can offer proper guidance if this feels exhausting."
    },
    anxiety: {
      title: "Anxiety Self-Reflection (10 Questions)",
      questions: [
        "1. Do you worry excessively about everyday situations, future plans, or outcomes?",
        "2. Do you find it hard to switch off 'what if' scenarios in your mind?",
        "3. Do you feel tense, keyed up, or on edge without a clear immediate threat?",
        "4. Do you notice physical signs like a fast heartbeat, tight chest, or shallow breathing?",
        "5. Do you feel muscle tension in your shoulders, jaw, neck, or stomach?",
        "6. Does worry make it harder to fall asleep or stay asleep?",
        "7. Do you feel easily startled or fatigued from staying on high alert?",
        "8. Do you avoid situations or decisions because anxiety feels overwhelming?",
        "9. Do you seek frequent reassurance from others to calm down?",
        "10. Does ongoing worry interfere with your focus, comfort, or daily activities?"
      ],
      highText: "Several anxiety and tension patterns appeared often. This is only an at-home self-check—reaching out to a specialist can help you find steady coping support."
    },
    depression: {
      title: "Depression Self-Reflection (10 Questions)",
      questions: [
        "1. Have you felt sad, down, or heavy-hearted most of the day?",
        "2. Have you felt a drop in interest or pleasure in things you usually enjoy?",
        "3. Do you often feel low energy, sluggishness, or mental heaviness?",
        "4. Have you felt hopeless, discouraged, or overly self-critical?",
        "5. Has your sleep changed—sleeping too much or struggling with poor sleep?",
        "6. Has your appetite or eating pattern shifted noticeably?",
        "7. Do even simple daily tasks feel harder to start or complete?",
        "8. Do you feel disconnected or withdrawn from friends or family?",
        "9. Do you have trouble concentrating or making everyday choices?",
        "10. Have these low-mood patterns lasted over days and affected your wellbeing?"
      ],
      highText: "Several low-mood and low-energy patterns showed up frequently. Online checks cannot diagnose depression—please consider talking to a specialist or helpline if you feel weighed down."
    }
  };

  let currentTopic = "adhd";

  function renderTopicQuestions(topicKey) {
    currentTopic = topicKey;
    const item = topicData[topicKey];
    $("#activeTopicHeading").text(item.title);
    $("#topicResultBox").html("");

    const html = item.questions.map((qText, idx) => {
      const qName = `t_${topicKey}_q${idx + 1}`;
      return `
        <p class="q-title">${qText}</p>
        <div class="radio-row">
          <label><input type="radio" name="${qName}" value="0" required /> Rarely</label>
          <label><input type="radio" name="${qName}" value="1" /> Sometimes</label>
          <label><input type="radio" name="${qName}" value="2" /> Often</label>
        </div>
      `;
    }).join("");

    $("#topicQuestionsContainer").html(html);
  }

  if ($("#topicQuestionsContainer").length) {
    renderTopicQuestions("adhd");

    $(".topic-tab").on("click", function () {
      $(".topic-tab").removeClass("active");
      $(this).addClass("active");
      renderTopicQuestions($(this).data("topic"));
    });

    $("#singleTopicForm").on("submit", function (e) {
      e.preventDefault();
      let total = 0;
      for (let i = 1; i <= 10; i++) {
        total += parseInt($(`input[name='t_${currentTopic}_q${i}']:checked`).val() || "0", 10);
      }

      const item = topicData[currentTopic];
      let level = "Lower Pattern Frequency";
      let guidance = "Fewer frequent patterns appeared in this section today. Talking to a specialist is still always an option if something feels off.";

      if (total >= 13) {
        level = "Higher Pattern Frequency";
        guidance = item.highText;
      } else if (total >= 7) {
        level = "Moderate Pattern Frequency";
        guidance = "Some patterns appeared noticeably in this area. Paying attention to rest, stress, and talking to a specialist if needed can be helpful.";
      }

      $("#topicResultBox").html(`
        <strong>${item.title} — ${level} (Score: ${total}/20)</strong><br>
        <span>${guidance}</span>
      `);
    });
  }

  // 4-4-4 Circle Breathing Timer
  let breathInterval = null;
  let stepIndex = 0;
  let completedRounds = 0;

  function updateBreathCircle() {
    if (stepIndex > 0 && stepIndex % 12 === 0) {
      completedRounds++;
      $("#breathRound").text("Completed Rounds: " + completedRounds);
    }

    const cyclePos = stepIndex % 12;
    const circle = $("#breathCircle");
    circle.removeClass("inhale hold exhale");

    if (cyclePos < 4) {
      circle.addClass("inhale");
      $("#breathCount").text((4 - cyclePos) + "s");
      $("#breathPhase").text("Inhale");
    } else if (cyclePos < 8) {
      circle.addClass("hold");
      $("#breathCount").text((8 - cyclePos) + "s");
      $("#breathPhase").text("Hold");
    } else {
      circle.addClass("exhale");
      $("#breathCount").text((12 - cyclePos) + "s");
      $("#breathPhase").text("Exhale");
    }
  }

  $("#startBreath").on("click", function () {
    clearInterval(breathInterval);
    stepIndex = 0;
    completedRounds = 0;
    $("#breathRound").text("Completed Rounds: 0");
    updateBreathCircle();

    breathInterval = setInterval(function () {
      stepIndex++;
      updateBreathCircle();
    }, 1000);
  });

  $("#stopBreath").on("click", function () {
    clearInterval(breathInterval);
    stepIndex = 0;
    $("#breathCircle").removeClass("inhale hold exhale");
    $("#breathCount").text("4s");
    $("#breathPhase").text("Ready");
  });

  // Gentle Reset Reminders (Water, Sunlight, Few Steps Walk, Chat with a Friend)
  $(".reset-chip").on("click", function () {
    $(this).toggleClass("done");
    $("#resetTipText").text($(this).data("tip"));
  });

  function loadDashboardData() {
    $.getJSON("api/get_data.php", function (data) {
      if (data.moods && data.moods.length) {
        const latestMoods = data.moods.slice(-4).reverse().map((m) =>
          `<div class="log-entry"><span class="mood-badge">${m.mood}</span> <strong>${m.cycle_phase || "None"}</strong> — ${m.note || "No note"}</div>`
        ).join("");
        $("#moodHistory").html(latestMoods);
      }

      if (data.gratitude && data.gratitude.length) {
        const latestGratitude = data.gratitude.slice(-4).reverse().map((g) =>
          `<div class="log-entry">✦ ${g.text || g.gratitude || ""}</div>`
        ).join("");
        $("#gratitudeList").html(latestGratitude);
      }
    });
  }
});