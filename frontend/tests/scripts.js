 document.getElementById("reviewBtn").addEventListener("click", async () => {
      const filetext = document.getElementById("filetext");
      const codetext = document.getElementById("codetext");
      const output = document.getElementById("output");

      let code = "";
      let filename = "codetext.txt";

      if (filetext.files.length > 0) {
        const file = filetext.files[0];
        filename = file.name;
        const reader = new FileReader();
        reader.onload = async (e) => {
          code = e.target.result;
          await sendCode(code, filename);
        };
        reader.readAsText(file);
      } else {
        code = codetext.value.trim();
        await sendCode(code, filename);
      }

      async function sendCode(code, filename) {

        if (!code) {
          alert("file is not uploaded or textarea is emty");
          return;
        }

        output.textContent = "wait . sending code to AI";

        try {
          const res = await fetch("../../backend/php/review.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ code: code, file: filename })
          });

          const data = await res.json();
          output.textContent = JSON.stringify(data, null, 2);
        } catch (err) {
          output.textContent =  + err.message;
        }
      }
    });



