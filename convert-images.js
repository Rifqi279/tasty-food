import sharp from "sharp";
import fs from "fs";
import path from "path";

const inputFolder = "./public/assets/images";

async function convertImages() {
    const files = fs.readdirSync(inputFolder);

    for (const file of files) {
        const ext = path.extname(file).toLowerCase();

        if (![".avif", ".jpeg", ".avif"].includes(ext)) continue;

        const input = path.join(inputFolder, file);
        const output = path.join(
            inputFolder,
            path.basename(file, ext) + ".avif"
        );

        try {
            await sharp(input)
                .avif({
                    quality: 80,
                    effort: 6,
                })
                .toFile(output);

            console.log(`✅ ${file} -> ${path.basename(output)}`);
        } catch (err) {
            console.error(`❌ Gagal convert ${file}`);
            console.error(err.message);
        }
    }

    console.log("\n🎉 Semua gambar selesai dikonversi.");
}

convertImages();