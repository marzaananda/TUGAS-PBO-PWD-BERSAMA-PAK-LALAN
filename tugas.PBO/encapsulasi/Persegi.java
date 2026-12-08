package encapsulasi;

public class Persegi extends BangunDatar {
    private float sisi;

    private float hitungLuas() {
        return sisi * sisi;
    }

    protected float hitungKeliling() {
        return 4 * sisi;
    }

    public void setSisi(float sisi) {
        this.sisi = sisi;
    }

    public float getSisi() {
        return sisi;
    }

    public float getLuas() {
        return hitungLuas();
    }

    public float getKeliling() {
        return hitungKeliling();
    }
}